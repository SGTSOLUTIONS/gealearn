{{-- resources/views/learning/lessons/5-26-recap.blade.php --}}
{{-- CONTENT ONLY --}}

<p>
    The 25 topics move from asking questions of vector data, through measuring and raster work, to placing data accurately on the Earth.
</p>

<h2>Learning goals</h2>
<ul>
    <li>Review the complete intermediate workflow</li>
    <li>Check your understanding with the practice checklist</li>
</ul>

<h2>Visual Guide: The Intermediate Workflow</h2>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Query</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            6.1 Spatial analysis<br>6.2 Attribute queries<br>6.3 Spatial queries
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Overlay</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            6.4 Buffer<br>6.5 Clip<br>6.6 Intersection<br>6.7 Union<br>6.8 Dissolve<br>6.9 Merge / split<br>6.10 Spatial join<br>6.11 Overlay
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Measure</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            6.12 Proximity<br>6.13 Network<br>6.14 Area / distance
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Raster</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            6.15 Raster analysis<br>6.16 Raster calc.<br>6.17 Terrain<br>6.18 Slope / aspect<br>6.19 Contours<br>6.20 Elevation
        </div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Locate</div>
        <div style="padding: 6px; text-align: left; background: #fff; line-height: 1.4;">
            6.21 Georeferencing<br>6.22 Transformation<br>6.23 Geocoding<br>6.24 GPS data<br>6.25 Field data
        </div>
    </div>
</div>
<div style="text-align: center; font-weight: bold; font-size: 14px; color: #04AA6D; margin-bottom: 20px;">
    Query &gt; Overlay &gt; Measure &gt; Raster &gt; Locate
</div>

<p>
    The diagram summarises the entire module as a five-stage pipeline. It moves from querying data, to overlaying and measuring it, analysing rasters, and finally locating field data accurately on the Earth.
</p>

<h2>Key Points (Practice Checklist)</h2>
<ul>
    <li>Select wards with population over 5000 using an expression.</li>
    <li>Select schools within 500 m of a river (buffer, then select by location).</li>
    <li>Clip, intersect and union two polygon layers and compare the results.</li>
    <li>Dissolve land-use polygons by class and calculate each area in hectares.</li>
    <li>Run a spatial join to add ward names to a point layer.</li>
    <li>From a DEM make a slope map, an aspect map and 20 m contours.</li>
    <li>Georeference a scanned map with at least 4 GCPs and check the RMSE.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Next:</strong> Module 6 &mdash; Remote Sensing (satellite imagery, classification, change detection, NDVI, LiDAR).</p>
</div>