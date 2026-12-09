<?php
// Topic 14.11: Spatial Analysis Modules
$topic_14_11 = <<<'HTML'
<p>
    Analysis modules package common GIS operations so users can run them without writing code.
    Provide clear parameter prompts, explicit measurement units and a well-structured result layer.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Expose buffer, intersect, spatial join and nearest tools to users</li>
    <li>Define clear parameter inputs, units and output layers</li>
    <li>Execute heavy spatial operations asynchronously with progress tracking</li>
</ul>

<h3>Visual Guide: Core Spatial Analysis Tools</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Buffer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Find features within 500 m</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Intersect</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Combine parcels with flood zones</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Spatial Join</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Count or sum features per ward</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Nearest</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Locate closest school or hospital</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Buffer &rarr; Intersect &rarr; Join &rarr; Nearest
</div>

<h3>Background execution</h3>
<ul>
    <li><strong>Buffer and intersect:</strong> Buffer finds what lies within a specified distance of a feature (such as 500 m around a hospital), while intersect / overlay combines layers, such as parcels with flood zones.</li>
    <li><strong>Spatial join and nearest:</strong> Spatial join counts or sums features inside each ward, and nearest locates the closest school, hospital or pipe.</li>
    <li><strong>Background execution:</strong> Run slow or large-area analyses as background jobs and show progress indicators so the interface remains responsive.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Test each analysis tool on a small area where you know the right answer.</p>
</div>
HTML;

echo $topic_14_11;
?>