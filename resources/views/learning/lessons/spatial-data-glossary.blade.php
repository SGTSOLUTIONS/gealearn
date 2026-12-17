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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Step 1</div>
        <div class="gx-body">Identify vector vs. raster</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Step 2</div>
        <div class="gx-body">Note raster cell resolution</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Step 3</div>
        <div class="gx-body">Look for NoData cells</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Step 4</div>
        <div class="gx-body">Check vector topology borders</div>
    </div>
</div>
<div class="gx-caption">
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