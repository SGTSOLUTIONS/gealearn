{{-- resources/views/learning/lessons/8-29-recap.blade.php --}}
{{-- CONTENT ONLY --}}

<p>
    The 28 topics go from Python basics to GIS libraries and APIs, then to automation and finished tools.
</p>

<h2>Learning goals</h2>
<ul>
    <li>Review the complete programming workflow</li>
    <li>Check your understanding with the practice checklist</li>
</ul>

<h2>Visual Guide: The Programming Workflow</h2>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Python core</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            10.1&ndash;10.2 Languages<br>10.3 Basics<br>10.4&ndash;10.5 Types, operators<br>10.6&ndash;10.7 Logic, loops<br>10.8 Functions<br>10.9 Collections<br>10.10&ndash;10.11 Files, errors<br>10.12 Packages
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Libraries</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            10.13 GeoPandas<br>10.14 Shapely<br>10.15 Fiona<br>10.16 Rasterio<br>10.17 PyProj<br>10.18 GDAL / OGR<br>10.19 NumPy<br>10.20 Pandas<br>10.21 Matplotlib
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 GIS APIs</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            10.22 PyQGIS<br>10.23 ArcPy
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Automate</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            10.24 Scripts<br>10.25 Batch
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Build</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            10.26 Processing<br>10.27 Custom tools<br>10.28 Projects
        </div>
    </div>
</div>
<div style="text-align: center; font-weight: bold; font-size: 14px; color: #04AA6D; margin-bottom: 20px;">
    Learn Python &gt; Use libraries &gt; Call GIS APIs &gt; Automate &gt; Build tools
</div>

<p>
    The diagram summarises the entire module as a five-stage pipeline, moving from Python basics to finished tools.
</p>

<h2>Key Points (Practice Checklist)</h2>
<ul>
    <li>Write a script that prints the name and population of every ward in a CSV.</li>
    <li>Read a shapefile with GeoPandas, reproject it and save it as GeoPackage.</li>
    <li>Use Shapely to buffer a point and test which points fall inside.</li>
    <li>Read a DEM with Rasterio and calculate the percentage of cells steeper than 15 degrees.</li>
    <li>Loop over a folder of files and convert each one, skipping any that fail.</li>
    <li>Turn one of your scripts into a QGIS Processing script with a dialog.</li>
</ul>
