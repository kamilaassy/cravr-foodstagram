<?php
// includes/functions.php

function formatCaption(string $text): string {
    $text = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $text = preg_replace('/@(\w+)/', '<a href="' . BASE_URL . '/profile.php?u=$1" class="mention">@$1</a>', $text);
    $text = preg_replace('/#(\w+)/', '<a href="' . BASE_URL . '/search.php?q=%23$1" class="hashtag">#$1</a>', $text);
    return nl2br($text);
}

function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return $diff . 's';
    if ($diff < 3600)   return floor($diff/60)    . 'm';
    if ($diff < 86400)  return floor($diff/3600)  . 'h';
    if ($diff < 604800) return floor($diff/86400) . 'd';
    return date('M d', strtotime($datetime));
}

function avatarUrl(?string $avatar): string {
    if ($avatar && file_exists(UPLOAD_DIR . $avatar)) return UPLOAD_URL . $avatar;
    return BASE_URL . '/assets/img/default_avatar.svg';
}

function uploadImage(array $file, string $prefix = 'img'): ?string {
    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    if (!in_array($file['type'], $allowed)) return null;
    if ($file['size'] > 15 * 1024 * 1024)  return null;
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = $prefix . '_' . uniqid('',true) . '.' . $ext;
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    if (move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $filename)) return $filename;
    return null;
}

function getCategories(PDO $pdo): array {
    static $cats = null;
    if ($cats === null) $cats = $pdo->query('SELECT * FROM food_categories ORDER BY name')->fetchAll();
    return $cats;
}

function getTasteTags(PDO $pdo): array {
    static $tags = null;
    if ($tags === null) $tags = $pdo->query('SELECT * FROM taste_tags ORDER BY name')->fetchAll();
    return $tags;
}

function getPosts(PDO $pdo, int $viewerId, int $page = 1, int $limit = 12,
                  ?string $q = null, ?int $userId = null,
                  ?int $catId = null, string $mode = 'recent'): array {
    $offset = ($page - 1) * $limit;
    $where  = ['1=1'];
    $params = [':viewer' => $viewerId];

    if ($q !== null && $q !== '') {
        $where[] = '(p.caption LIKE :q1 OR p.location_name LIKE :q2 OR u.username LIKE :q3 OR u.name LIKE :q4)';
        $params[':q1'] = $params[':q2'] = $params[':q3'] = $params[':q4'] = "%$q%";
    }
    if ($userId !== null) { $where[] = 'p.user_id = :uid'; $params[':uid'] = $userId; }
    if ($catId  !== null) { $where[] = 'p.category_id = :cid'; $params[':cid'] = $catId; }

    $orderBy = match($mode) {
        'trending' => '(SELECT COUNT(*) FROM likes WHERE post_id = p.id) + COALESCE(AVG(r2.score),0)*10 DESC, p.created_at DESC',
        'foryou'   => 'COALESCE(AVG(r2.score),0) DESC, (SELECT COUNT(*) FROM likes WHERE post_id = p.id) DESC, p.created_at DESC',
        default    => 'p.created_at DESC'
    };

    $whereSQL = implode(' AND ', $where);
    $sql = "SELECT p.*,
                   u.username, u.name, u.avatar,
                   fc.name  AS category_name,
                   fc.emoji AS category_emoji,
                   fc.color AS category_color,
                   (SELECT COUNT(*) FROM likes    WHERE post_id = p.id) AS like_count,
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) AS comment_count,
                   COALESCE(AVG(r2.score), 0)     AS avg_rating,
                   COUNT(DISTINCT r2.id)           AS rating_count,
                   EXISTS(SELECT 1 FROM likes   WHERE post_id = p.id AND user_id = :viewer) AS is_liked,
                   (SELECT score FROM ratings   WHERE post_id = p.id AND user_id = :viewer2) AS my_rating,
                   (SELECT GROUP_CONCAT(image_path ORDER BY order_num SEPARATOR '|')
                    FROM post_images WHERE post_id = p.id) AS images,
                   (SELECT GROUP_CONCAT(CONCAT(tt.emoji,'|',tt.name,'|',tt.color) SEPARATOR ';;')
                    FROM post_taste_tags ptt JOIN taste_tags tt ON tt.id = ptt.tag_id
                    WHERE ptt.post_id = p.id) AS taste_tags_raw
            FROM posts p
            JOIN users u ON u.id = p.user_id
            LEFT JOIN food_categories fc ON fc.id = p.category_id
            LEFT JOIN ratings r2 ON r2.post_id = p.id
            WHERE $whereSQL
            GROUP BY p.id, u.username, u.name, u.avatar, fc.name, fc.emoji, fc.color
            ORDER BY $orderBy
            LIMIT :lim OFFSET :off";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':viewer',  $viewerId, PDO::PARAM_INT);
    $stmt->bindValue(':viewer2', $viewerId, PDO::PARAM_INT);
    $stmt->bindValue(':lim',     $limit,    PDO::PARAM_INT);
    $stmt->bindValue(':off',     $offset,   PDO::PARAM_INT);
    foreach ($params as $k => $v) {
        if (in_array($k, [':viewer'])) continue;
        $stmt->bindValue($k, $v);
    }
    $stmt->execute();
    $rows = $stmt->fetchAll();

    foreach ($rows as &$r) {
        $r['image_list']  = $r['images'] ? explode('|', $r['images']) : [];
        $r['taste_tags']  = [];
        if ($r['taste_tags_raw']) {
            foreach (explode(';;', $r['taste_tags_raw']) as $t) {
                $parts = explode('|', $t);
                if (count($parts) === 3) $r['taste_tags'][] = ['emoji'=>$parts[0],'name'=>$parts[1],'color'=>$parts[2]];
            }
        }
        $r['avg_rating']   = round((float)$r['avg_rating'], 1);
        $r['my_rating']    = $r['my_rating'] ? (int)$r['my_rating'] : 0;
    }
    return $rows;
}

function getPost(PDO $pdo, int $postId, int $viewerId): ?array {
    $rows = getPosts($pdo, $viewerId, 1, 1);
    $sql  = "SELECT p.*,
                   u.username, u.name, u.avatar,
                   fc.name  AS category_name,
                   fc.emoji AS category_emoji,
                   fc.color AS category_color,
                   (SELECT COUNT(*) FROM likes    WHERE post_id = p.id) AS like_count,
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) AS comment_count,
                   COALESCE(AVG(r2.score), 0)  AS avg_rating,
                   COUNT(DISTINCT r2.id)        AS rating_count,
                   EXISTS(SELECT 1 FROM likes WHERE post_id = p.id AND user_id = :v1) AS is_liked,
                   (SELECT score FROM ratings   WHERE post_id = p.id AND user_id = :v2) AS my_rating,
                   (SELECT GROUP_CONCAT(image_path ORDER BY order_num SEPARATOR '|')
                    FROM post_images WHERE post_id = p.id) AS images,
                   (SELECT GROUP_CONCAT(CONCAT(tt.emoji,'|',tt.name,'|',tt.color) SEPARATOR ';;')
                    FROM post_taste_tags ptt JOIN taste_tags tt ON tt.id = ptt.tag_id
                    WHERE ptt.post_id = p.id) AS taste_tags_raw
            FROM posts p
            JOIN users u ON u.id = p.user_id
            LEFT JOIN food_categories fc ON fc.id = p.category_id
            LEFT JOIN ratings r2 ON r2.post_id = p.id
            WHERE p.id = :pid
            GROUP BY p.id, u.username, u.name, u.avatar, fc.name, fc.emoji, fc.color
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pid' => $postId, ':v1' => $viewerId, ':v2' => $viewerId]);
    $row = $stmt->fetch();
    if (!$row) return null;
    $row['image_list'] = $row['images'] ? explode('|', $row['images']) : [];
    $row['taste_tags'] = [];
    if ($row['taste_tags_raw']) {
        foreach (explode(';;', $row['taste_tags_raw']) as $t) {
            $parts = explode('|', $t);
            if (count($parts) === 3) $row['taste_tags'][] = ['emoji'=>$parts[0],'name'=>$parts[1],'color'=>$parts[2]];
        }
    }
    $row['avg_rating'] = round((float)$row['avg_rating'], 1);
    $row['my_rating']  = $row['my_rating'] ? (int)$row['my_rating'] : 0;
    return $row;
}

function getComments(PDO $pdo, int $postId): array {
    $stmt = $pdo->prepare(
        'SELECT c.*, u.username, u.name, u.avatar FROM comments c
         JOIN users u ON u.id = c.user_id
         WHERE c.post_id = ? AND c.parent_id IS NULL ORDER BY c.created_at ASC'
    );
    $stmt->execute([$postId]);
    return $stmt->fetchAll();
}

function isFollowing(PDO $pdo, int $followerId, int $followingId): bool {
    $stmt = $pdo->prepare('SELECT 1 FROM follows WHERE follower_id = ? AND following_id = ? LIMIT 1');
    $stmt->execute([$followerId, $followingId]);
    return (bool)$stmt->fetchColumn();
}

function getUserStats(PDO $pdo, int $userId): array {
    $stmt = $pdo->prepare(
        'SELECT
           (SELECT COUNT(*) FROM posts   WHERE user_id   = :id1) AS posts,
           (SELECT COUNT(*) FROM follows WHERE following_id = :id2) AS followers,
           (SELECT COUNT(*) FROM follows WHERE follower_id  = :id3) AS following'
    );
    $stmt->execute([':id1' => $userId, ':id2' => $userId, ':id3' => $userId]);
    return $stmt->fetch() ?: ['posts'=>0,'followers'=>0,'following'=>0];
}

function getUserTasteProfile(PDO $pdo, int $userId): array {
    $stmt = $pdo->prepare(
        'SELECT tt.name, tt.emoji, tt.color, COALESCE(utp.score,0) AS score
         FROM taste_tags tt
         LEFT JOIN user_taste_prefs utp ON utp.tag_id = tt.id AND utp.user_id = ?
         ORDER BY score DESC'
    );
    $stmt->execute([$userId]);
    $tags  = $stmt->fetchAll();
    $max   = max(array_column($tags, 'score') ?: [1]);
    foreach ($tags as &$t) {
        $t['pct'] = $max > 0 ? min(100, round($t['score'] / $max * 100)) : 0;
    }
    return $tags;
}

function getTasteBadges(array $tasteProfile): array {
    $badges = [
        ['min'=>80, 'tag'=>'Spicy',  'label'=>'🌶️ Spice Addict'],
        ['min'=>80, 'tag'=>'Sweet',  'label'=>'🍯 Sweet Tooth'],
        ['min'=>80, 'tag'=>'Umami',  'label'=>'🍄 Umami Hunter'],
        ['min'=>80, 'tag'=>'Savory', 'label'=>'🧂 Savory Soul'],
        ['min'=>80, 'tag'=>'Rich',   'label'=>'💰 Rich Palate'],
        ['min'=>60, 'tag'=>'Crispy', 'label'=>'✨ Crispy Lover'],
        ['min'=>60, 'tag'=>'Creamy', 'label'=>'🧈 Cream Dream'],
        ['min'=>60, 'tag'=>'Fresh',  'label'=>'🌿 Fresh Fanatic'],
        ['min'=>60, 'tag'=>'Smoky',  'label'=>'💨 Smoky Vibes'],
    ];
    $result = [];
    foreach ($tasteProfile as $t) {
        foreach ($badges as $b) {
            if ($t['name'] === $b['tag'] && $t['pct'] >= $b['min']) {
                $result[] = $b['label'];
            }
        }
    }
    return array_slice($result, 0, 3);
}

function getLeaderboard(PDO $pdo, int $limit = 10): array {
    $stmt = $pdo->prepare(
        "SELECT p.id, p.caption, p.created_at,
                u.username, u.name, u.avatar,
                fc.name AS category_name, fc.emoji AS category_emoji,
                COALESCE(AVG(r.score), 0)  AS avg_rating,
                COUNT(DISTINCT r.id)        AS rating_count,
                (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS like_count,
                (SELECT image_path FROM post_images WHERE post_id = p.id ORDER BY order_num LIMIT 1) AS thumb
         FROM posts p
         JOIN users u ON u.id = p.user_id
         LEFT JOIN food_categories fc ON fc.id = p.category_id
         LEFT JOIN ratings r ON r.post_id = p.id
         WHERE p.created_at >= NOW() - INTERVAL 7 DAY
         GROUP BY p.id, u.username, u.name, u.avatar, fc.name, fc.emoji
         HAVING rating_count >= 1
         ORDER BY avg_rating DESC, like_count DESC
         LIMIT :lim"
    );
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    foreach ($rows as &$r) $r['avg_rating'] = round((float)$r['avg_rating'], 1);
    return $rows;
}

function getAllPostLocations(PDO $pdo, ?int $catId = null): array {
    $where = 'p.location_lat IS NOT NULL AND p.location_lng IS NOT NULL';
    $params = [];
    if ($catId) { $where .= ' AND p.category_id = ?'; $params[] = $catId; }
    $stmt = $pdo->prepare(
        "SELECT p.id, p.location_name, p.location_lat, p.location_lng, p.caption,
                u.username, u.name, fc.emoji AS category_emoji,
                COALESCE(AVG(r.score),0) AS avg_rating,
                (SELECT image_path FROM post_images WHERE post_id = p.id ORDER BY order_num LIMIT 1) AS thumb
         FROM posts p JOIN users u ON u.id = p.user_id
         LEFT JOIN food_categories fc ON fc.id = p.category_id
         LEFT JOIN ratings r ON r.post_id = p.id
         WHERE $where
         GROUP BY p.id, u.username, u.name, fc.emoji"
    );
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
    foreach ($rows as &$r) {
        $r['thumb_url']   = ($r['thumb'] && file_exists(UPLOAD_DIR.$r['thumb'])) ? UPLOAD_URL.$r['thumb'] : '';
        $r['avg_rating']  = round((float)$r['avg_rating'], 1);
    }
    return $rows;
}

// Stars HTML helper
function starsHtml(float $rating, bool $interactive = false, int $postId = 0): string {
    if ($interactive) {
        $html = '<div class="stars-interactive" data-post-id="' . $postId . '">';
        for ($i = 1; $i <= 5; $i++) {
            $filled = $rating >= $i ? 'filled' : '';
            $html .= '<span class="star ' . $filled . '" data-value="' . $i . '">★</span>';
        }
        $html .= '</div>';
        return $html;
    }
    if ($rating == 0) return '<span class="stars-empty">Not rated</span>';
    $full  = floor($rating);
    $half  = $rating - $full >= 0.5 ? 1 : 0;
    $empty = 5 - $full - $half;
    return '<span class="stars-display">'
         . str_repeat('<span class="s-full">★</span>', $full)
         . str_repeat('<span class="s-half">½</span>', $half)
         . str_repeat('<span class="s-empty">★</span>', $empty)
         . ' <span class="s-num">' . number_format($rating, 1) . '</span>'
         . '</span>';
}
