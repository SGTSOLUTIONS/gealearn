<p>
    Data is added to a project from files, databases or web services. QGIS can read
    most common GIS formats directly, so you rarely need to convert files before
    opening them. Choosing a sensible default format such as GeoPackage avoids many
    common problems later.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Add vector, raster and tabular data</li>
    <li>Use the Data Source Manager</li>
    <li>Add web services</li>
</ul>

<h3>Data types</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Vector</div>
        <div class="gx-body"><p><code>.shp</code>, <code>.geojson</code>, <code>.gpkg</code>, <code>.kml</code></p></div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Raster</div>
        <div class="gx-body"><p><code>.tif</code>, DEM, imagery</p></div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Tabular</div>
        <div class="gx-body"><p><code>.csv</code>, <code>.xlsx</code> with x and y columns</p></div>
    </div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Web services</div>
        <div class="gx-body"><p>WMS, WFS and XYZ tiles</p></div>
    </div>
</div>

<h3>Ways to add data</h3>
<ul>
    <li><strong>Menu:</strong> Layer &gt; Add Layer (vector, raster, delimited text and more).</li>
    <li><strong>Drag and drop:</strong> drag a file from the Browser panel or a folder onto the map canvas.</li>
    <li><strong>Data Source Manager:</strong> <code>Ctrl+L</code> gathers every source type in one window.</li>
</ul>

<h3>Which vector format?</h3>
<ul>
    <li><strong>Shapefile (.shp)</strong> – very common but made of several files, with short field names. Keep <code>.shp</code>, <code>.shx</code>, <code>.dbf</code> and <code>.prj</code> together.</li>
    <li><strong>GeoPackage (.gpkg)</strong> – one modern file that can hold many layers. The best default.</li>
    <li><strong>GeoJSON (.geojson)</strong> – text based and popular for web maps.</li>
</ul>

<h3>Add a CSV with coordinates</h3>
<ol>
    <li>Open Layer &gt; Add Layer &gt; Add Delimited Text Layer.</li>
    <li>Choose the CSV file.</li>
    <li>Set X field = longitude and Y field = latitude.</li>
    <li>Set the Geometry CRS to EPSG:4326, then click Add.</li>
</ol>

<div class="tip">
    <p style="margin:0">
        <strong>Practical tip:</strong> After loading, glance at the layer's CRS
        (right-click &gt; Layer CRS) before you analyse, because a wrong CRS makes
        every measurement unreliable.
    </p>
</div>