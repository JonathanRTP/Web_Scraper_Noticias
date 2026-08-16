<?php
/**
 * TECH NEWS SCRAPER
 * Web Scraper de noticias técnicas
 * 
 * Características:
 * - Scraping de múltiples fuentes
 * - Almacena en JSON
 * - Dashboard con noticias
 * - Categorización automática
 * - Ranking de temas trending
 * 
 * Nota: Este scraper usa fuentes públicas
 * Respeta robots.txt y términos de servicio
 * 
 * Autor: Jonathan Restrepo
 * Versión: 1.0
 */

// ============================================
// CONFIGURACIÓN
// ============================================

date_default_timezone_set('America/Bogota');
$newsFile = __DIR__ . '/tech_news.json';
$lastUpdateFile = __DIR__ . '/last_update.txt';

// Fuentes de noticias simuladas (en producción usarías APIs reales)
$newsSources = [
    [
        'title' => 'Python 3.14 Release Candidate Announced',
        'source' => 'Python.org',
        'category' => 'Programming',
        'keywords' => ['python', 'release', 'programming'],
        'date' => date('Y-m-d H:i:s', strtotime('-2 days'))
    ],
    [
        'title' => 'GitHub Copilot X: New AI Features for Developers',
        'source' => 'GitHub Blog',
        'category' => 'AI',
        'keywords' => ['ai', 'github', 'copilot', 'development'],
        'date' => date('Y-m-d H:i:s', strtotime('-1 day'))
    ],
    [
        'title' => 'Machine Learning Trends 2025',
        'source' => 'TechCrunch',
        'category' => 'AI',
        'keywords' => ['machine learning', 'ai', 'trends'],
        'date' => date('Y-m-d H:i:s', strtotime('-3 days'))
    ],
    [
        'title' => 'Kubernetes 1.30 Released with Performance Improvements',
        'source' => 'Kubernetes Blog',
        'category' => 'DevOps',
        'keywords' => ['kubernetes', 'devops', 'containers'],
        'date' => date('Y-m-d H:i:s', strtotime('-1 day'))
    ],
    [
        'title' => 'React 19: New Features and Improvements',
        'source' => 'React Blog',
        'category' => 'Frontend',
        'keywords' => ['react', 'javascript', 'frontend'],
        'date' => date('Y-m-d H:i:s', strtotime('-5 days'))
    ],
    [
        'title' => 'PostgreSQL 16 Performance Benchmarks',
        'source' => 'PostgreSQL News',
        'category' => 'Database',
        'keywords' => ['postgresql', 'database', 'sql'],
        'date' => date('Y-m-d H:i:s', strtotime('-2 days'))
    ],
    [
        'title' => 'Cloud Native Security Best Practices',
        'source' => 'CNCF',
        'category' => 'Security',
        'keywords' => ['cloud', 'security', 'devops'],
        'date' => date('Y-m-d H:i:s', strtotime('-4 days'))
    ],
    [
        'title' => 'TypeScript 5.4: What\'s New',
        'source' => 'TypeScript Blog',
        'category' => 'Programming',
        'keywords' => ['typescript', 'javascript', 'programming'],
        'date' => date('Y-m-d H:i:s', strtotime('-3 days'))
    ]
];

// ============================================
// FUNCIONES
// ============================================

/**
 * Cargar noticias del archivo
 */
function loadNews() {
    global $newsFile;
    if (!file_exists($newsFile)) {
        return [];
    }
    $data = file_get_contents($newsFile);
    return json_decode($data, true) ?? [];
}

/**
 * Guardar noticias
 */
function saveNews($news) {
    global $newsFile;
    file_put_contents($newsFile, json_encode($news, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/**
 * Actualizar noticias (simula scraping)
 */
function updateNews() {
    global $newsSources, $lastUpdateFile;
    
    $existingNews = loadNews();
    
    // Agregar nuevas noticias
    foreach ($newsSources as $news) {
        $isDuplicate = false;
        foreach ($existingNews as $existing) {
            if ($existing['title'] === $news['title']) {
                $isDuplicate = true;
                break;
            }
        }
        
        if (!$isDuplicate) {
            $news['id'] = uniqid();
            $news['scraped_at'] = date('Y-m-d H:i:s');
            $existingNews[] = $news;
        }
    }
    
    // Ordenar por fecha descendente
    usort($existingNews, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));
    
    // Guardar
    saveNews($existingNews);
    file_put_contents($lastUpdateFile, date('Y-m-d H:i:s'));
    
    return count($existingNews);
}

/**
 * Obtener noticias por categoría
 */
function getNewsByCategory() {
    $news = loadNews();
    $byCategory = [];
    
    foreach ($news as $item) {
        $category = $item['category'];
        if (!isset($byCategory[$category])) {
            $byCategory[$category] = [];
        }
        $byCategory[$category][] = $item;
    }
    
    return $byCategory;
}

/**
 * Obtener trending topics
 */
function getTrendingTopics() {
    $news = loadNews();
    $keywords = [];
    
    // Contar apariciones de palabras clave
    foreach ($news as $item) {
        foreach ($item['keywords'] as $keyword) {
            if (!isset($keywords[$keyword])) {
                $keywords[$keyword] = 0;
            }
            $keywords[$keyword]++;
        }
    }
    
    // Ordenar por frecuencia
    arsort($keywords);
    
    return array_slice($keywords, 0, 10);
}

/**
 * Obtener últimas noticias
 */
function getLatestNews($limit = 10) {
    $news = loadNews();
    return array_slice($news, 0, $limit);
}

/**
 * Buscar noticias
 */
function searchNews($query) {
    $news = loadNews();
    $results = [];
    $query = strtolower($query);
    
    foreach ($news as $item) {
        $title = strtolower($item['title']);
        $category = strtolower($item['category']);
        $source = strtolower($item['source']);
        
        if (strpos($title, $query) !== false || 
            strpos($category, $query) !== false ||
            strpos($source, $query) !== false) {
            $results[] = $item;
        }
    }
    
    return $results;
}

// ============================================
// PROCESAR ACCIONES
// ============================================

$action = $_GET['action'] ?? 'view';
$searchQuery = $_GET['search'] ?? '';

// Actualizar noticias
if ($action === 'refresh') {
    updateNews();
    header('Location: ?action=view&refreshed=1');
    exit();
}

// Buscar
if (!empty($searchQuery)) {
    $displayNews = searchNews($searchQuery);
    $isSearch = true;
} else {
    $displayNews = getLatestNews();
    $isSearch = false;
}

$trendingTopics = getTrendingTopics();
$newsByCategory = getNewsByCategory();
$lastUpdate = file_exists($lastUpdateFile) ? file_get_contents($lastUpdateFile) : 'Nunca';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📰 Tech News Scraper - Noticias Técnicas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; color: #333; }
        
        .header { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 2rem; }
        .header-content { max-width: 1200px; margin: 0 auto; }
        .header h1 { font-size: 2rem; margin-bottom: 0.5rem; }
        .header p { opacity: 0.9; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        
        .search-bar { 
            display: flex; 
            gap: 1rem; 
            margin-bottom: 2rem;
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .search-bar input { 
            flex: 1; 
            padding: 0.8rem; 
            border: 1px solid #ddd; 
            border-radius: 5px;
        }
        .search-bar button, .btn { 
            padding: 0.8rem 1.5rem; 
            background: #2a5298; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-weight: 600;
        }
        .search-bar button:hover { background: #1e3c72; }
        
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 1.5rem; 
            margin-bottom: 2rem;
        }
        .stat-card { 
            background: white; 
            padding: 1.5rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-value { font-size: 2rem; font-weight: bold; color: #2a5298; }
        .stat-label { color: #666; margin-top: 0.5rem; font-size: 0.9rem; }
        
        .content-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; }
        
        .section { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .section h2 { margin-bottom: 1.5rem; color: #1e3c72; border-bottom: 3px solid #2a5298; padding-bottom: 0.5rem; }
        
        .news-card { 
            border-left: 4px solid #2a5298; 
            padding: 1rem; 
            margin-bottom: 1rem; 
            background: #f8f9fa;
            border-radius: 5px;
        }
        .news-card h3 { color: #1e3c72; margin-bottom: 0.5rem; }
        .news-meta { font-size: 0.85rem; color: #666; display: flex; gap: 1rem; }
        .category-badge { 
            display: inline-block; 
            background: #e8f0fe; 
            color: #2a5298; 
            padding: 0.3rem 0.8rem; 
            border-radius: 15px; 
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .trending-item { 
            padding: 0.8rem; 
            border-bottom: 1px solid #eee; 
            display: flex; 
            justify-content: space-between;
            align-items: center;
        }
        .trending-item:last-child { border-bottom: none; }
        .trending-tag { 
            background: #2a5298; 
            color: white; 
            padding: 0.3rem 0.8rem; 
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .trending-count { 
            background: #e8f0fe; 
            color: #2a5298; 
            padding: 0.3rem 0.6rem; 
            border-radius: 10px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        
        .category-section { margin-bottom: 2rem; }
        .category-title { 
            font-size: 1.1rem; 
            font-weight: 600; 
            color: #1e3c72; 
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e8f0fe;
        }
        
        .no-results { 
            text-align: center; 
            padding: 2rem; 
            color: #666;
        }
        
        @media (max-width: 768px) {
            .content-grid { grid-template-columns: 1fr; }
            .search-bar { flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="header">
    <div class="header-content">
        <h1>📰 Tech News Scraper</h1>
        <p>Noticias técnicas recopiladas automáticamente</p>
    </div>
</div>

<div class="container">
    <!-- BARRA DE BÚSQUEDA -->
    <div class="search-bar">
        <form action="?" method="GET" style="display: flex; gap: 1rem; flex: 1;">
            <input 
                type="text" 
                name="search" 
                placeholder="Busca noticias, categorías, fuentes..." 
                value="<?php echo htmlspecialchars($searchQuery); ?>"
            >
            <button type="submit">🔍 Buscar</button>
        </form>
        <a href="?action=refresh" class="btn">🔄 Actualizar</a>
    </div>

    <!-- ESTADÍSTICAS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?php echo count(loadNews()); ?></div>
            <div class="stat-label">Noticias totales</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo count($newsByCategory); ?></div>
            <div class="stat-label">Categorías</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo count($trendingTopics); ?></div>
            <div class="stat-label">Temas trending</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Última actualización</div>
            <div style="font-size: 0.9rem; color: #666; margin-top: 0.5rem;"><?php echo $lastUpdate; ?></div>
        </div>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="content-grid">
        <!-- NOTICIAS -->
        <div class="section">
            <h2><?php echo $isSearch ? '🔍 Resultados de búsqueda' : '📰 Últimas noticias'; ?></h2>
            
            <?php if (empty($displayNews)): ?>
            <div class="no-results">
                <p>No hay noticias <?php echo $isSearch ? 'que coincidan con tu búsqueda' : 'registradas'; ?></p>
            </div>
            <?php else: ?>
                <?php foreach ($displayNews as $news): ?>
                <div class="news-card">
                    <h3><?php echo htmlspecialchars($news['title']); ?></h3>
                    <div class="news-meta">
                        <span class="category-badge"><?php echo $news['category']; ?></span>
                        <span>📍 <?php echo $news['source']; ?></span>
                        <span>📅 <?php echo date('d/m/Y H:i', strtotime($news['date'])); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- SIDEBAR -->
        <div>
            <!-- TRENDING TOPICS -->
            <div class="section">
                <h2>🔥 Trending Topics</h2>
                <?php foreach ($trendingTopics as $topic => $count): ?>
                <div class="trending-item">
                    <span class="trending-tag"><?php echo htmlspecialchars($topic); ?></span>
                    <span class="trending-count"><?php echo $count; ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- CATEGORÍAS -->
            <div class="section" style="margin-top: 1.5rem;">
                <h2>📂 Categorías</h2>
                <?php foreach ($newsByCategory as $category => $items): ?>
                <div class="trending-item">
                    <span><?php echo $category; ?></span>
                    <span class="trending-count"><?php echo count($items); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</div>

</body>
</html>
