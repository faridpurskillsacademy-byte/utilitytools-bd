<?php
require_once __DIR__ . '/db.php';

$collection = $_GET['collection'] ?? '';
$id = $_GET['id'] ?? null;
$method = $_SERVER['REQUEST_METHOD'];

$allowedCollections = [
    'admin_settings',
    'ads',
    'calculator_usage',
    'ad_analytics',
    'contact_submissions'
];

if (!in_array($collection, $allowedCollections)) {
    http_response_code(404);
    echo json_encode(['code' => 404, 'message' => 'Collection not found or unsupported.']);
    exit;
}

try {
    $pdo = getDbConnection();

    // -------------------------------------------------------------
    // COLLECTION: admin_settings
    // -------------------------------------------------------------
    if ($collection === 'admin_settings') {
        if ($method === 'GET') {
            $stmt = $pdo->query("SELECT * FROM admin_settings ORDER BY id ASC LIMIT 1");
            $row = $stmt->fetch();
            if ($row) {
                // Decode JSON fields if present
                if (!empty($row['social_media_links'])) {
                    $decoded = json_decode($row['social_media_links'], true);
                    $row['social_media_links'] = is_array($decoded) ? $decoded : [];
                } else {
                    $row['social_media_links'] = [];
                }
                $row['google_ads_enabled'] = (bool)$row['google_ads_enabled'];
                $row['facebook_pixel_enabled'] = (bool)$row['facebook_pixel_enabled'];
                echo json_encode([$row]);
            } else {
                echo json_encode([]);
            }
            exit;
        }

        if ($method === 'POST' || $method === 'PUT') {
            $data = getJsonInput();
            $social = isset($data['social_media_links']) 
                ? (is_array($data['social_media_links']) ? json_encode($data['social_media_links']) : $data['social_media_links'])
                : '{}';
            
            $stmt = $pdo->query("SELECT id FROM admin_settings LIMIT 1");
            $existing = $stmt->fetch();
            $targetId = $id ?: ($existing['id'] ?? generateId());

            if ($existing) {
                $sql = "UPDATE admin_settings SET 
                    google_ads_account_id = :google_ads_account_id,
                    google_ads_client_id = :google_ads_client_id,
                    google_ads_unit_ids = :google_ads_unit_ids,
                    google_ads_enabled = :google_ads_enabled,
                    ad_network = :ad_network,
                    ad_network_api_key = :ad_network_api_key,
                    gsc_verification_code = :gsc_verification_code,
                    gsc_property_url = :gsc_property_url,
                    ga4_tracking_id = :ga4_tracking_id,
                    ga4_property_id = :ga4_property_id,
                    facebook_pixel_id = :facebook_pixel_id,
                    facebook_pixel_enabled = :facebook_pixel_enabled,
                    ad_networks = :ad_networks,
                    social_media_links = :social_media_links
                    WHERE id = :id";
            } else {
                $sql = "INSERT INTO admin_settings (
                    id, google_ads_account_id, google_ads_client_id, google_ads_unit_ids,
                    google_ads_enabled, ad_network, ad_network_api_key, gsc_verification_code,
                    gsc_property_url, ga4_tracking_id, ga4_property_id, facebook_pixel_id,
                    facebook_pixel_enabled, ad_networks, social_media_links
                ) VALUES (
                    :id, :google_ads_account_id, :google_ads_client_id, :google_ads_unit_ids,
                    :google_ads_enabled, :ad_network, :ad_network_api_key, :gsc_verification_code,
                    :gsc_property_url, :ga4_tracking_id, :ga4_property_id, :facebook_pixel_id,
                    :facebook_pixel_enabled, :ad_networks, :social_media_links
                )";
            }

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id' => $targetId,
                ':google_ads_account_id' => $data['google_ads_account_id'] ?? '',
                ':google_ads_client_id' => $data['google_ads_client_id'] ?? '',
                ':google_ads_unit_ids' => $data['google_ads_unit_ids'] ?? '',
                ':google_ads_enabled' => !empty($data['google_ads_enabled']) ? 1 : 0,
                ':ad_network' => $data['ad_network'] ?? 'adsense',
                ':ad_network_api_key' => $data['ad_network_api_key'] ?? '',
                ':gsc_verification_code' => $data['gsc_verification_code'] ?? '',
                ':gsc_property_url' => $data['gsc_property_url'] ?? '',
                ':ga4_tracking_id' => $data['ga4_tracking_id'] ?? '',
                ':ga4_property_id' => $data['ga4_property_id'] ?? '',
                ':facebook_pixel_id' => $data['facebook_pixel_id'] ?? '',
                ':facebook_pixel_enabled' => !empty($data['facebook_pixel_enabled']) ? 1 : 0,
                ':ad_networks' => is_array($data['ad_networks'] ?? null) ? json_encode($data['ad_networks']) : ($data['ad_networks'] ?? '{}'),
                ':social_media_links' => $social
            ]);

            // Fetch and return the updated record
            $fetchStmt = $pdo->prepare("SELECT * FROM admin_settings WHERE id = ?");
            $fetchStmt->execute([$targetId]);
            $updated = $fetchStmt->fetch();
            if ($updated && !empty($updated['social_media_links'])) {
                $updated['social_media_links'] = json_decode($updated['social_media_links'], true);
            }
            echo json_encode($updated);
            exit;
        }
    }

    // -------------------------------------------------------------
    // COLLECTION: ads
    // -------------------------------------------------------------
    if ($collection === 'ads') {
        if ($method === 'GET') {
            $placement = $_GET['placement'] ?? null;
            $active = isset($_GET['active']) ? (int)$_GET['active'] : null;

            $query = "SELECT * FROM ads WHERE 1=1";
            $params = [];

            if ($placement) {
                $query .= " AND placement = ?";
                $params[] = $placement;
            }
            if ($active !== null) {
                $query .= " AND active = ?";
                $params[] = $active;
            }

            $query .= " ORDER BY created_at DESC";
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            $rows = $stmt->fetchAll();

            foreach ($rows as &$r) {
                $r['active'] = (bool)$r['active'];
            }
            echo json_encode($rows);
            exit;
        }

        if ($method === 'POST') {
            $data = getJsonInput();
            $newId = generateId();
            $stmt = $pdo->prepare("INSERT INTO ads (id, title, description, link, image, placement, active) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $newId,
                $data['title'] ?? '',
                $data['description'] ?? '',
                $data['link'] ?? '',
                $data['image'] ?? '',
                $data['placement'] ?? 'home_sidebar',
                isset($data['active']) && $data['active'] ? 1 : 0
            ]);

            $fetch = $pdo->prepare("SELECT * FROM ads WHERE id = ?");
            $fetch->execute([$newId]);
            echo json_encode($fetch->fetch());
            exit;
        }

        if ($method === 'DELETE') {
            if (!$id) {
                http_response_code(400);
                echo json_encode(['code' => 400, 'message' => 'Missing ID to delete.']);
                exit;
            }
            $stmt = $pdo->prepare("DELETE FROM ads WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
            exit;
        }
    }

    // -------------------------------------------------------------
    // COLLECTION: calculator_usage
    // -------------------------------------------------------------
    if ($collection === 'calculator_usage') {
        if ($method === 'POST') {
            $data = getJsonInput();
            $stmt = $pdo->prepare("INSERT INTO calculator_usage (calculator_name, user_session_id, category) VALUES (?, ?, ?)");
            $stmt->execute([
                $data['calculator_name'] ?? 'unknown',
                $data['user_session_id'] ?? '',
                $data['category'] ?? ''
            ]);
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
            exit;
        }

        if ($method === 'GET') {
            // For admin analytics overview
            $stmt = $pdo->query("SELECT calculator_name, user_session_id, category, created_at FROM calculator_usage ORDER BY created_at DESC LIMIT 500");
            $rows = $stmt->fetchAll();
            echo json_encode($rows);
            exit;
        }
    }

    // -------------------------------------------------------------
    // COLLECTION: ad_analytics
    // -------------------------------------------------------------
    if ($collection === 'ad_analytics') {
        if ($method === 'POST') {
            $data = getJsonInput();
            $stmt = $pdo->prepare("INSERT INTO ad_analytics (ad_id, ad_title, placement, impressions, clicks) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['ad_id'] ?? '',
                $data['ad_title'] ?? '',
                $data['placement'] ?? '',
                intval($data['impressions'] ?? 0),
                intval($data['clicks'] ?? 0)
            ]);
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
            exit;
        }

        if ($method === 'GET') {
            $stmt = $pdo->query("SELECT * FROM ad_analytics ORDER BY created_at DESC LIMIT 200");
            echo json_encode($stmt->fetchAll());
            exit;
        }
    }

    // -------------------------------------------------------------
    // COLLECTION: contact_submissions
    // -------------------------------------------------------------
    if ($collection === 'contact_submissions') {
        if ($method === 'POST') {
            $data = getJsonInput();
            $name = trim($data['name'] ?? '');
            $email = trim($data['email'] ?? '');
            $subject = trim($data['subject'] ?? '');
            $message = trim($data['message'] ?? '');
            $phone = trim($data['phone'] ?? 'Not provided');

            if (empty($name) || empty($email) || empty($message)) {
                http_response_code(400);
                echo json_encode(['code' => 400, 'message' => 'Name, email, and message are required.']);
                exit;
            }

            $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, subject, message, phone) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message, $phone]);
            $insertedId = $pdo->lastInsertId();

            // Send notification email to site admin if mail() is enabled
            if (defined('ADMIN_NOTIFICATION_EMAIL') && !empty(ADMIN_NOTIFICATION_EMAIL)) {
                $to = ADMIN_NOTIFICATION_EMAIL;
                $mailSubject = "New Contact Inquiry from utilitytools.bd: " . $subject;
                $mailBody = "You received a new message from $name ($email):\n\nPhone: $phone\nSubject: $subject\n\nMessage:\n$message\n";
                $headers = "From: webmaster@" . ($_SERVER['SERVER_NAME'] ?? 'utilitytools.bd') . "\r\n" .
                           "Reply-To: $email\r\n" .
                           "X-Mailer: PHP/" . phpversion();
                @mail($to, $mailSubject, $mailBody, $headers);
            }

            echo json_encode([
                'id' => $insertedId,
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => $message,
                'phone' => $phone
            ]);
            exit;
        }

        if ($method === 'GET') {
            $stmt = $pdo->query("SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 100");
            echo json_encode($stmt->fetchAll());
            exit;
        }
    }

} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'code' => 500,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}

