<?php
// Topic 15.17: WFS Reference
$topic_15_17 = <<<'HTML'
<p>
    Web Feature Service (WFS) is an OGC standard for serving raw vector data (features) over the web.
    Unlike WMS, which returns an image, WFS returns the actual geometry and attributes in formats like GeoJSON or GML.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Write a GetFeature request</li>
    <li>Filter WFS results</li>
    <li>Understand WFS-T for editing</li>
</ul>

<h3>Visual Guide: WFS Request Cycle</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Client</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sends GetFeature request</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Server</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Queries the database</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Data</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Returns GeoJSON/GML</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Client Render</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Browser draws the vectors</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Request &rarr; Query &rarr; Data &rarr; Render
</div>

<h3>Main WFS Requests</h3>
<ul>
    <li><strong>GetCapabilities:</strong> Lists available feature types (layers) and supported operations.</li>
    <li><strong>DescribeFeatureType:</strong> Returns the schema (columns, data types) for a specific feature type.</li>
    <li><strong>GetFeature:</strong> The core request to retrieve features. Use parameters like <code>TYPENAMES</code> (or <code>TYPENAME</code>), <code>BBOX</code>, and <code>COUNT</code>.</li>
    <li><strong>Transaction (WFS-T):</strong> Allows inserting, updating, or deleting features. Requires authentication and proper permissions.</li>
</ul>

<h3>Filtering and Output</h3>
<ul>
    <li><strong>Output Formats:</strong> Specify with <code>outputFormat</code> (e.g., <code>application/json</code> for GeoJSON, or <code>GML3</code>).</li>
    <li><strong>Filters:</strong> Use the <code>filter</code> parameter with OGC filter encoding, or use vendor-specific options like <code>CQL_FILTER</code> in GeoServer for quick queries (e.g., <code>population > 5000</code>).</li>
    <li><strong>Limiting Results:</strong> Always use <code>count</code> (WFS 2.0) or <code>maxFeatures</code> (WFS 1.1) to prevent server overload.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> If you only need to display a map, use WMS. Use WFS only when the client needs to read or edit the actual geometry and attributes.</p>
</div>
HTML;

echo $topic_15_17;
?>