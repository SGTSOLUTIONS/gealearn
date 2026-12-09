<?php
// Topic 12.2: 2D vs 3D GIS
$topic_12_2 = <<<'HTML'
<p>
    2D GIS describes features by their x, y position on a flat map. 3D GIS adds height (z), which gives volume, depth and a realistic view.
    A 3D scene shows height differences, building volume, slopes and what hides behind what. Analysis such as visibility, shadow and clearance between objects needs the Z value.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Compare 2D footprints and 3D scenes</li>
    <li>Identify tasks best suited to 2D versus 3D</li>
    <li>Explain the added data and computing costs of 3D</li>
    <li>Maintain a 2D master layer with height attributes</li>
</ul>

<h3>Visual Guide: From 2D Map to 3D Scene</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 2D Map (x, y)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Footprints: area, length, position</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Add Height (z)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Clear vertical reference</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 3D Scene</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Footprints + height (x, y, z)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 3D Analysis</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Volume, height, line of sight, shadow</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    2D Map &rarr; Add Height &rarr; 3D Scene &rarr; 3D Analysis
</div>

<h3>What 2D does well & Costs of 3D</h3>
<ul>
    <li><strong>2D:</strong> A 2D map is simple, fast and ideal for area, length, density and thematic maps. Most everyday tasks, such as ward maps or land-use maps, are best kept in 2D.</li>
    <li><strong>Costs:</strong> Data is larger and harder to collect, software needs more computer power, and display takes more care. Heights must be accurate and use a clear vertical reference.</li>
    <li><strong>Choosing:</strong> Use 2D when position and area are enough, and 3D when height changes the answer. Many projects keep 2D data as the master and generate the 3D view from it.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep the 2D layer as the source of truth and add height as an attribute. You can always create 3D from it.</p>
</div>
HTML;

echo $topic_12_2;
?>