<?php
// CRS Topic 6: Main Components of a CRS & Datums
$crs_6 = <<<'HTML'
<p>
    A CRS combines a datum, ellipsoid, coordinate system, map projection (for PCS), and measurement units. An ellipsoid models the Earth's approximate shape, while a datum anchors that model to the physical Earth. Mismatched datums can shift features by tens or hundreds of metres unless properly transformed.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the five components of a CRS</li>
    <li>Define datum and ellipsoid</li>
    <li>Compare major datums</li>
</ul>

<h3>Visual Guide: Five CRS Components &amp; WGS 84</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Datum</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Reference framework on Earth</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Ellipsoid</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Mathematical Earth shape model</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Coord Sys</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Axes &amp; orientation rules</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Projection</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Curved to flat (in PCS)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Units</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Degrees, metres or other units</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; WGS 84: a = 6,378,137 m, 1/f = 298.257223563, b &asymp; 6,356,752 m &rarr;
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 8px; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">WGS 84 (EPSG:4326)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">ETRS89 (EPSG:4258)</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">NAD83 (EPSG:4269) &amp; GDA2020 (EPSG:7844)</div>
</div>

<h3>Major datums</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Datum</th>
            <th style="padding:10px; text-align:left;">Coverage</th>
            <th style="padding:10px; text-align:left;">Primary Application</th>
        </tr>
        <tr><td style="padding:10px;">WGS 84</td><td style="padding:10px;">Global</td><td style="padding:10px;">GPS satellites, international datasets, and web mapping (EPSG:4326)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">ETRS89</td><td style="padding:10px;">Europe</td><td style="padding:10px;">Fixed to the stable Eurasian tectonic plate (EPSG:4258)</td></tr>
        <tr><td style="padding:10px;">NAD83</td><td style="padding:10px;">North America</td><td style="padding:10px;">Modern North American geodetic datum replacing NAD27 (EPSG:4269)</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">GDA2020</td><td style="padding:10px;">Australia</td><td style="padding:10px;">Modern Australian national geocentric datum (EPSG:7844)</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Two layers referencing different datums can appear offset by tens or hundreds of metres on the ground unless properly transformed.</p>
</div>
HTML;

echo $crs_6;
?>