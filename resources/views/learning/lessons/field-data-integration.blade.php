
{{-- resources/views/learning/lessons/5-25-field-data.blade.php --}}
{{-- CONTENT ONLY --}}

<p>
    Field data integration brings data collected on mobile devices back into the master GIS database.
    It is the final step in the field data collection lifecycle.
</p>

<h2>Learning goals</h2>
<ul>
    <li>Understand the field data integration workflow</li>
    <li>Prepare for mobile data collection</li>
    <li>Merge field data safely into the master database</li>
</ul>

<h2>Visual Guide: Field Data Integration Cycle</h2>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Plan</div>
        <div class="gx-body">Design layers, fields and dropdown lists</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Collect</div>
        <div class="gx-body">Mobile app in the field: points, photos, notes</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Sync</div>
        <div class="gx-body">Upload to cloud or cable to the office</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Review</div>
        <div class="gx-body">Check position, attributes, photos</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Merge</div>
        <div class="gx-body">Add to master dataset; keep raw copy</div>
    </div>
</div>

<div class="gx-caption">
    &larr; next survey round &rarr;
</div>

<div class="gx-chips">
    <div class="gx-chip">QField</div>
    <div class="gx-chip">Mergin Maps</div>
    <div class="gx-chip">ArcGIS Field Maps</div>
    <div class="gx-chip">ODK / KoBoToolbox</div>
</div>


<p>
    The diagram shows the cyclical workflow of field data integration. Planning is key to preventing errors later. After data is collected, it must be synced, reviewed, and safely merged into the master database, keeping a raw copy for backup.
</p>



<h3>Common challenges</h3>
<ul>
    <li><strong>Coordinate Mismatch:</strong> If points appear in the ocean, the GPS recorded in WGS 84 but QGIS is interpreting the numbers in a different CRS.</li>
    <li><strong>Missing Attributes:</strong> Field forms sometimes export blank columns. Clean the table before analysis.</li>
    <li><strong>Data Duplication:</strong> Syncing offline data can sometimes create duplicate points if not managed carefully.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always validate field data for accuracy and completeness visually on the map before running your main analysis.</p>
</div>
