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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Footprints</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Clean polygons + base &amp; height fields</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Extrude / LoD</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Flat blocks, pitched roofs or 3D meshes</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Ground Anchor</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sit cleanly on terrain DEM without floating</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Urban Use</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Solar roofs, shadows, views &amp; density</div>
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