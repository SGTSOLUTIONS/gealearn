<?php
// Topic 19.2: Spatial Data Glossary
$topic_19_2 = <<<'HTML'
<p>
    Terms that describe how spatial data is structured and measured, from vector and raster to metadata.
    Use vector for discrete boundaries and assets such as roads and parcels, and use raster for continuous surfaces and imagery such as elevation.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Tell vector from raster</li>
    <li>Explain resolution and NoData</li>
    <li>Say what metadata and topology record</li>
</ul>

<h3>Visual Guide: Reading a Dataset</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Step 1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Identify vector vs. raster</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">Step 2</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Note raster cell resolution</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Step 3</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Look for NoData cells</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Step 4</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Check vector topology borders</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Identify &rarr; Resolution &rarr; NoData &rarr; Topology
</div>

<h3>Main spatial data terms</h3>
<ul>
    <li><strong>Vector:</strong> Represents points, lines and polygons with exact coordinates.</li>
    <li><strong>Raster:</strong> A grid of cells each holding a value.</li>
    <li><strong>Resolution:</strong> The cell size (smaller cells mean more detail).</li>
    <li><strong>Metadata:</strong> Records data about the data: source, date, CRS and owner.</li>
    <li><strong>Topology:</strong> Describes relationships such as adjacency and connectivity between features.</li>
    <li><strong>NoData:</strong> A special value that marks cells with no information, so they are not counted as zero.</li>
</ul>

<h3>Quality and detail of spatial data</h3>
<p>
    The kind of thing you map decides the data type. The resolution trade-off means finer cells show more detail but make files larger and slower.
</p>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use vector for boundaries and assets, raster for continuous surfaces and imagery.</p>
</div>
HTML;

echo $topic_19_2;
?>