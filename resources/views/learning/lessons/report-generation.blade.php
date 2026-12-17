<?php
// Topic 14.13: Report Generation
$topic_14_13 = <<<'HTML'
<p>
    Reports turn project data into printable summaries with maps, tables and charts.
    Design a fixed layout with a title, map, table, chart and footer, driven by user-selected parameters such as ward, date or property.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Build reusable templates combining maps, tables and charts</li>
    <li>Populate report metrics directly from database queries</li>
    <li>Include provenance metadata (source, date, user) on every export</li>
</ul>

<h3>Visual Guide: From Data to a Printable Report</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Query</div>
        <div class="gx-body">Filter by ward, date or property</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Map Image</div>
        <div class="gx-body">Export map from layout or server</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Template</div>
        <div class="gx-body">Combine title, map, table &amp; chart</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Export Output</div>
        <div class="gx-body">PDF or Excel/CSV with source &amp; date</div>
    </div>
</div>
<div class="gx-caption">
    Query &rarr; Map &rarr; Template &rarr; Export
</div>

<h3>Map image & Output formats</h3>
<ul>
    <li><strong>Map image:</strong> Render and embed a crisp map image exported directly from the layout engine or from the map server.</li>
    <li><strong>Output formats:</strong> Provide PDF exports for clean sharing and printing, alongside Excel or CSV exports for further spreadsheet analysis.</li>
    <li><strong>Accuracy and metadata:</strong> Ensure every number comes directly from a database query rather than manual entry, and stamp the data source, date and user onto each report.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Start with the three reports users ask for most and polish those.</p>
</div>
HTML;

echo $topic_14_13;
?>