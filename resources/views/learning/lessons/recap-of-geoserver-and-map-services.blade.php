{{-- resources/views/learning/lessons/11-19-recap.blade.php --}}
{{-- CONTENT ONLY --}}

<p>
    The 17 topics go from installing GeoServer to publishing data, serving it through OGC services, tuning and securing it, and connecting web clients.
</p>

<h2>Learning goals</h2>
<ul>
    <li>Review the complete GeoServer workflow</li>
    <li>Check your understanding with the practice checklist</li>
</ul>

<h2>Visual Guide: The GeoServer Workflow</h2>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Set up</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            12.1 Introduction<br>12.2 Installation
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Publish</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            12.3 Workspaces<br>12.4 Vector layers<br>12.5 Raster layers<br>12.6 PostGIS<br>12.7 CRS<br>12.8 SLD styling
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Services</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            12.9 WMS<br>12.10 WFS<br>12.11 WCS<br>12.12 WMTS
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Tune</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            12.13 Tile caching<br>12.14 Security<br>12.15 Performance
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Connect</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            12.16 OpenLayers<br>12.17 CesiumJS<br>12.18 Troubleshooting
        </div>
    </div>
</div>
<div style="text-align: center; font-weight: bold; font-size: 14px; color: #04AA6D; margin-bottom: 20px;">
    Set up &gt; Publish &gt; Serve &gt; Tune &gt; Connect
</div>

<p>
    The diagram summarises the entire module as a five-stage pipeline, from installation to connecting web clients.
</p>

<h2>Key Points (Practice Checklist)</h2>
<ul>
    <li>Install GeoServer, log in and change the default admin password.</li>
    <li>Create a workspace and publish a shapefile or GeoPackage as a layer.</li>
    <li>Connect a PostGIS store and publish a table with a spatial index.</li>
    <li>Write an SLD that colours wards by population using rules and filters.</li>
    <li>Request the same layer through WMS GetMap and WFS GetFeature (GeoJSON).</li>
    <li>Seed a tile cache for zoom levels 0 to 8 and view it through WMTS.</li>
    <li>Show your layer in an OpenLayers map and fix any CORS error.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Next:</strong> Module 13 &mdash; 3D GIS Development (3D data formats, 3D Tiles, CesiumJS, terrain and building visualization).</p>
</div>