# 📰 Tech News Scraper - Web Scraper de Noticias Técnicas

Web scraper profesional para recopilar, almacenar y analizar noticias técnicas. Incluye búsqueda, trending topics y categorización automática.

---

## 🎯 Características

- ✅ **Scraping automático** — Recopila noticias de múltiples fuentes
- ✅ **Trending topics** — Identifica temas más populares
- ✅ **Categorización** — Organiza noticias por categoría
- ✅ **Búsqueda avanzada** — Filtra por título, categoría, fuente
- ✅ **Dashboard visual** — Interfaz intuitiva y moderna
- ✅ **Persistencia JSON** — Almacena noticias sin base de datos

---

## 🚀 Cómo usar

### Instalación

```bash
# Descarga el archivo news-scraper.php
cd tech-news-scraper

# Ejecuta con PHP built-in server
php -S localhost:8000

# Abre en el navegador
http://localhost:8000/news-scraper.php
```

---

## 📊 Funcionalidades

### Dashboard Principal
Visualiza en tiempo real:
- **Noticias totales** — Cantidad acumulada
- **Categorías** — Número de categorías disponibles
- **Temas trending** — Top 10 palabras clave más frecuentes
- **Última actualización** — Timestamp del último scrape

### Búsqueda
Busca noticias por:
- Título
- Categoría
- Fuente
- Palabras clave

### Trending Topics
- Ranking de palabras clave más frecuentes
- Contador de apariciones
- Actualización automática

### Categorización
Agrupa noticias por:
- Programming
- AI
- DevOps
- Frontend
- Database
- Security

### Actualización
- Botón "Actualizar" para ejecutar nuevo scrape
- Evita duplicados automáticamente
- Ordena por fecha descendente

---

## 📁 Estructura de archivos

```
tech-news-scraper/
├── news-scraper.php      # Aplicación principal
├── tech_news.json        # Base de datos (generada automáticamente)
├── last_update.txt       # Timestamp de última actualización
└── README.md             # Este archivo
```

---

## 💾 Datos guardados

Las noticias se guardan en `tech_news.json`:

```json
[
  {
    "id": "id_unico",
    "title": "Python 3.14 Release Candidate Announced",
    "source": "Python.org",
    "category": "Programming",
    "keywords": ["python", "release", "programming"],
    "date": "2025-01-13 10:30:45",
    "scraped_at": "2025-01-15 15:45:30"
  }
]
```

---

## 🔍 Funciones PHP principales

**loadNews()** — Carga noticias desde JSON

**saveNews()** — Guarda noticias en JSON

**updateNews()** — Ejecuta el scrape y evita duplicados

**getNewsByCategory()** — Agrupa por categoría

**getTrendingTopics()** — Calcula palabras clave frecuentes

**searchNews()** — Búsqueda inteligente

**getLatestNews()** — Obtiene últimas noticias

---

## 🎨 Interfaz

- **Colores:** Gradiente azul profesional
- **Responsive:** Se adapta a móvil, tablet, desktop
- **Búsqueda:** Barra de búsqueda integrada
- **Trending:** Panel lateral con temas populares
- **Categorías:** Sidebar con conteo por categoría

---

## 🧠 Conceptos PHP utilizados

- **Web Scraping** — Recopilación de datos
- **JSON** — Almacenamiento y persistencia
- **Array functions** — `array_filter`, `usort`, `array_slice`
- **String functions** — `strpos`, `strtolower`
- **Date/Time** — Manejo de fechas
- **Búsqueda** — Filtrado inteligente
- **HTML/CSS** — Interfaz integrada

---

## 📈 Casos de uso

1. **Agregador de noticias** — Centro de noticias técnicas personalizadas
2. **Análisis de tendencias** — Monitorea qué se habla en tech
3. **Investigación** — Recopila información sobre temas específicos
4. **Alertas** — Notifica sobre nuevas noticias de interés
5. **Portfolio** — Demuestra skills de web scraping

---

## 🔧 Personalización

### Agregar nuevas fuentes

Modifica el array `$newsSources` en el código:

```php
$newsSources = [
    [
        'title' => 'Tu noticia aquí',
        'source' => 'Nombre de la fuente',
        'category' => 'Tu categoría',
        'keywords' => ['palabra1', 'palabra2'],
        'date' => date('Y-m-d H:i:s')
    ]
];
```

### Cambiar categorías

Edita el `<select>` en el HTML:

```html
<select name="category">
    <option>Tu categoría 1</option>
    <option>Tu categoría 2</option>
</select>
```

---

## 🚀 Próximas mejoras

- [ ] API REST para acceder a datos
- [ ] Base de datos MySQL
- [ ] Scraping real con Goutte o cURL
- [ ] Alertas por email
- [ ] Gráficos con Chart.js
- [ ] Filtros por rango de fechas
- [ ] Exportar a CSV/PDF
- [ ] Sistema de usuarios
- [ ] Categorías personalizadas
- [ ] Suscripciones por tema

---

## ⚠️ Nota importante

Este scraper usa **noticias simuladas** para demostración. En producción:

✅ Respeta `robots.txt` de sitios
✅ No hagas requests excesivos
✅ Revisa términos de servicio
✅ Usa APIs oficiales cuando estén disponibles
✅ Implementa delays entre requests
✅ Identifícate con User-Agent válido

---

## 📚 Recursos recomendados

- [PHP cURL](https://www.php.net/manual/en/book.curl.php) — Para hacer requests HTTP
- [Goutte](https://goutte.readthedocs.io/) — Web scraper PHP
- [Simple HTML DOM Parser](http://simplehtmldom.sourceforge.net/) — Parser HTML
- [Composer](https://getcomposer.org/) — Gestor de dependencias

---

## 👤 Autor

**Jonathan Restrepo** — [github.com/JonathanRTP](https://github.com/JonathanRTP)
