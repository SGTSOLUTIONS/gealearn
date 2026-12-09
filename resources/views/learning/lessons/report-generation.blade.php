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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Query</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Filter by ward, date or property</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Map Image</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Export map from layout or server</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Template</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Combine title, map, table &amp; chart</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Export Output</div>
        <div style="padding: 6px; background: #fff; flex: 1;">PDF or Excel/CSV with source &amp; date</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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