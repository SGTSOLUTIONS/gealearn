<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vector Data - GIS Lesson</title>
    
</head>
<body>

   

    <!-- Main Content -->
    <div class="content-container">
        
        <p>
            Vector data is a type of geographic data used in Geographic Information Systems (GIS) to represent real-world features using coordinates and geometric shapes. It helps identify the exact locations, shapes, lengths, and boundaries of geographic features on a map.
        </p>

        <h2>Learning goals</h2>
        <p>Represents geographical features using coordinates.</p>
        <ul>
            <li>Point – Well, borewell, school, building location</li>
            <li>Line – Roads, rivers, pipelines</li>
            <li>Polygon – Land parcels, wards, lakes, administrative boundaries</li>
        </ul>

        <div class="note">
            <p style="margin:0"><strong>Note:</strong> Vector data represents geographic features using three basic geometry types: points for locations, lines for paths, and polygons for areas.</p>
        </div>

        <h2>1. Point</h2>
        <p>A point represents a specific location on the Earth's surface. It is defined by coordinates, such as latitude and longitude, and is used to show features that can be represented by a single location on a map.</p>
        
        <ul>
            <li><strong>Examples:</strong> Wells, Trees, Bus stops, Hospitals, Schools, GPS survey locations, Weather stations.</li>
            <li><strong>Practical application:</strong> Points can be used to map the locations of hospitals in a city, identify water wells in a village, or mark GPS survey locations during fieldwork.</li>
        </ul>

        <h2>2. Line</h2>
        <p>A line represents a linear geographic feature that has length. It is formed by connecting two or more coordinate points and is used to represent features that follow a path or extend from one location to another.</p>
        
        <ul>
            <li><strong>Examples:</strong> Roads and highways, Rivers and streams, Railway tracks, Water pipelines, Electric transmission lines, Footpaths and trails, Drainage networks.</li>
            <li><strong>Practical application:</strong> Lines can be used to map road networks, trace the flow of rivers, plan transportation routes, and identify the paths of pipelines or electricity transmission lines.</li>
        </ul>

        <h2>3. Polygon</h2>
        <p>A polygon represents a geographic area enclosed by a boundary. It is formed by connecting coordinate points to create a closed shape. Polygons are used to represent features that cover a specific area on the Earth's surface.</p>
        
        <ul>
            <li><strong>Examples:</strong> Lakes and ponds, Forest areas, Land parcels, District and state boundaries, Agricultural fields, Buildings and property boundaries, Protected wildlife areas.</li>
            <li><strong>Practical application:</strong> Polygons can be used to calculate the area of agricultural fields, map forest coverage, identify land ownership boundaries, and determine the areas covered by lakes or administrative districts.</li>
        </ul>

        <h3>Common GIS vector formats</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Format</th>
            <th style="padding:10px; text-align:left;">Extension</th>
            <th style="padding:10px; text-align:left;">Description</th>
        </tr>
        <tr><td style="padding:10px;"><code>Shapefile</code></td><td style="padding:10px;">.shp</td><td style="padding:10px;">Common GIS vector format</td></tr>
        <tr><td style="padding:10px;"><code>GeoJSON</code></td><td style="padding:10px;">.geojson, .json</td><td style="padding:10px;">JSON-based geographic data format</td></tr>
        <tr><td style="padding:10px;"><code>KML</code></td><td style="padding:10px;">.kml</td><td style="padding:10px;">Geographic data for Google Earth</td></tr>
        <tr><td style="padding:10px;"><code>GeoPackage</code></td><td style="padding:10px;">.gpkg</td><td style="padding:10px;">SQLite-based spatial database file</td></tr>
        <tr><td style="padding:10px;"><code>GeoDatabase</code></td><td style="padding:10px;">.gdb</td><td style="padding:10px;">Esri geodatabase format</td></tr>
        <tr><td style="padding:10px;"><code>CSV with coordinates</code></td><td style="padding:10px;">.csv</td><td style="padding:10px;">Tabular data containing latitude and longitude</td></tr>
        <tr><td style="padding:10px;"><code>GeoParquet</code></td><td style="padding:10px;">.parquet</td><td style="padding:10px;">Columnar format for large-scale spatial data</td></tr>
    </table>
</div>

        <h2>Importance of Vector Data</h2>
        <p>Vector data is widely used in GIS because it represents geographic features with clearly defined locations, paths, and boundaries. It supports several important applications, including:</p>
        
        <ul>
            <li><strong>Urban planning:</strong> Mapping roads, buildings, and property boundaries.</li>
            <li><strong>Transportation:</strong> Analyzing road networks and planning routes.</li>
            <li><strong>Agriculture:</strong> Mapping farmland and calculating field areas.</li>
            <li><strong>Environmental management:</strong> Mapping forests, rivers, lakes, and protected areas.</li>
            <li><strong>Land management:</strong> Identifying land parcels and administrative boundaries.</li>
            <li><strong>Utility management:</strong> Mapping water pipelines, drainage systems, and electricity networks.</li>
        </ul>

        <div class="tip">
            <p style="margin:0"><strong>Tip:</strong> Vector data represents geographic features using three basic geometry types: points for locations, lines for paths, and polygons for areas. These types help GIS users map, measure, analyze, and manage real-world geographic features accurately.</p>
        </div>

    </div>

</body>
</html>