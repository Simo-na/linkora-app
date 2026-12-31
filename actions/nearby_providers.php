<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/customer_auth.php';

header('Content-Type: application/json; charset=utf-8');

$latitude = filter_input(INPUT_GET, 'latitude', FILTER_VALIDATE_FLOAT);
$longitude = filter_input(INPUT_GET, 'longitude', FILTER_VALIDATE_FLOAT);
$radius = filter_input(INPUT_GET, 'radius', FILTER_VALIDATE_FLOAT);
$search = trim((string) ($_GET['search'] ?? ''));
$location = trim((string) ($_GET['location'] ?? ''));
$category = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);

if ($latitude === false || $longitude === false || $latitude === null || $longitude === null || $latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
    http_response_code(422);
    echo json_encode(['error' => 'Please provide valid location coordinates.']);
    exit;
}
$radius = $radius === false || $radius === null ? 5.0 : $radius;
if ($radius < 1 || $radius > 10) {
    http_response_code(422);
    echo json_encode(['error' => 'Search radius must be between 1 and 50 km.']);
    exit;
}

$where = ["u.status='active'", 'pp.latitude IS NOT NULL', 'pp.longitude IS NOT NULL'];
$params = [(float) $latitude, (float) $longitude, (float) $latitude];
if ($search !== '') {
    $where[] = '(pp.business_name LIKE ? OR pp.description LIKE ? OR s.name LIKE ? OR s.description LIKE ?)';
    $term = '%' . $search . '%';
    array_push($params, $term, $term, $term, $term);
}
if ($location !== '') {
    $where[] = '(pp.location LIKE ? OR pp.address LIKE ?)';
    $term = '%' . $location . '%';
    array_push($params, $term, $term);
}
if ($category) {
    $where[] = 's.category_id=?';
    $params[] = $category;
}
$params[] = (float) $radius;

$distance = '(6371 * ACOS(LEAST(1, GREATEST(-1, COS(RADIANS(?)) * COS(RADIANS(pp.latitude)) * COS(RADIANS(pp.longitude) - RADIANS(?)) + SIN(RADIANS(?)) * SIN(RADIANS(pp.latitude)))))';
$sql = "SELECT pp.id,pp.business_name,pp.location,pp.address,pp.latitude,pp.longitude,pp.verification_status,pp.availability_status,u.profile_image,MIN(s.name) main_service,COALESCE(ROUND(AVG(CASE WHEN r.status='visible' THEN r.rating END),1),0) rating,COUNT(CASE WHEN r.status='visible' THEN r.id END) review_count,{$distance} distance_km FROM provider_profiles pp JOIN users u ON u.id=pp.user_id LEFT JOIN services s ON s.provider_id=pp.id AND s.status='active' LEFT JOIN reviews r ON r.provider_id=pp.id WHERE " . implode(' AND ', $where) . ' GROUP BY pp.id HAVING distance_km <= ? ORDER BY distance_km ASC';
$query = db()->prepare($sql);
$query->execute($params);
$providers = array_map(static function (array $provider): array {
    $provider['id'] = (int) $provider['id'];
    $provider['latitude'] = (float) $provider['latitude'];
    $provider['longitude'] = (float) $provider['longitude'];
    $provider['distance_km'] = round((float) $provider['distance_km'], 1);
    $provider['rating'] = (float) $provider['rating'];
    $provider['review_count'] = (int) $provider['review_count'];
    $provider['profile_url'] = url('customer/provider_profile.php?id=' . $provider['id']);
    $provider['request_url'] = url('customer/provider_profile.php?id=' . $provider['id'] . '#provider-services');
    $provider['image_url'] = profile_image_url($provider['profile_image'] ?? null);
    unset($provider['profile_image']);
    return $provider;
}, $query->fetchAll());
echo json_encode(['providers' => $providers], JSON_UNESCAPED_SLASHES);