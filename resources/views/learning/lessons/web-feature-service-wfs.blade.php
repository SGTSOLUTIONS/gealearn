<?php
// Topic 11.10: Web Feature Service (WFS)
$topic_11_10 = <<<'HTML'
<p>
    WFS returns the real vector features, with geometry and attributes, and can also edit them.
    A WFS exchange returns data rather than a picture: the client asks, GeoServer queries the store and features come back.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Write a GetFeature request</li>
    <li>Filter and limit results</li>
    <li>Explain WFS-T</li>
</ul>

<h3>Visual Guide: One Feature Request</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">Client</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sends GetFeature</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">GeoServer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Queries the store</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Features</div>
        <div style="padding: 6px; background: #fff; flex: 1;">GeoJSON or GML</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Client &rarr; GeoServer &rarr; Features
</div>

<h3>A GetFeature request</h3>
<p>GetFeature asks GeoServer for the features themselves, and a filter and a count keep the answer small and relevant.</p>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    http://localhost:8080/geoserver/city/ows<br>
    ?service=WFS&amp;version=2.0.0&amp;request=GetFeature<br>
    &amp;typeNames=city:wards<br>
    &amp;outputFormat=application/json<br>
    &amp;count=10<br>
    &amp;cql_filter=pop%3E5000
</div>

<h3>Main WFS requests</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left; width:35%;">Request</th>
            <th style="padding:10px; text-align:left; width:65%;">Purpose</th>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">GetCapabilities</td>
            <td style="padding:10px; border:1px solid #ddd;">Lists the layers</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">DescribeFeatureType</td>
            <td style="padding:10px; border:1px solid #ddd;">Lists the fields</td>
        </tr>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">GetFeature</td>
            <td style="padding:10px; border:1px solid #ddd;">Reads features</td>
        </tr>
        <tr style="background:#f9fbfd;">
            <td style="padding:10px; border:1px solid #ddd;">Transaction</td>
            <td style="padding:10px; border:1px solid #ddd;">Edits features (WFS-T)</td>
        </tr>
    </table>
</div>
<ul>
    <li>Formats: GML, GeoJSON, CSV and zipped shapefile; limit with count (WFS 2.0) or maxFeatures (WFS 1.x); URL-encode special characters, e.g. > as %3E.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use count while testing so a huge layer does not freeze your browser.</p>
</div>
HTML;

echo $topic_11_10;
?>