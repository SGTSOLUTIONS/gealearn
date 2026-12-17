<?php
// Topic: 3D Building Modeling
$topic_3d_building = <<<'HTML'
<p>
    3D building modeling represents structures with height, roof geometry, and architectural or semantic detail across levels of detail. Workflows range from attribute-driven footprint extrusions to detailed roof models, lidar-derived surfaces, and CityGML/BIM standards. Accurate building heights and ground elevations support urban planning, solar potential, and shadow analysis.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Compare building extrusions with detailed 3D building models</li>
    <li>Understand Levels of Detail (LoD) and key height attributes</li>
    <li>Apply 3D buildings to shadow, line-of-sight, and urban studies</li>
</ul>

<h3>Visual Guide: From 2D Footprints to 3D Buildings</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Footprints</div>
        <div class="gx-body">Clean polygons + base &amp; height fields</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Extrude / LoD</div>
        <div class="gx-body">Flat blocks, pitched roofs or 3D meshes</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Ground Anchor</div>
        <div class="gx-body">Sit cleanly on terrain DEM without floating</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Urban Use</div>
        <div class="gx-body">Solar roofs, shadows, views &amp; density</div>
    </div>
</div>

<h3>Modeling approaches compared</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Approach</th>
            <th style="padding:10px; text-align:left;">Detail Level</th>
            <th style="padding:10px; text-align:left;">Best Fit</th>
        </tr>
        <tr><td style="padding:10px;">Attribute Extrusion</td><td style="padding:10px;">Flat-topped block polygons driven by height or floor count</td><td style="padding:10px;">Rapid citywide massing, zoning, and overview visuals</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Roof &amp; LoD Models</td><td style="padding:10px;">Pitched/complex roofs, wall/roof surfaces, and semantic tags</td><td style="padding:10px;">Rooftop solar modeling, urban climate, and 3D city twins</td></tr>
        <tr><td style="padding:10px;">Detailed Mesh / BIM</td><td style="padding:10px;">Fine architectural facades, interior/exterior elements</td><td style="padding:10px;">Site-level design reviews and facility management</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Check whether your height attribute is height above ground or elevation above sea level so buildings do not float or sink on sloping terrain.</p>
</div>
HTML;

echo $topic_3d_building;
?>