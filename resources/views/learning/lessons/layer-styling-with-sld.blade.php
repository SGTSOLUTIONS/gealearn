<?php
// Topic 11.8: Layer Styling with SLD
$topic_11_8 = <<<'HTML'
<p>
    SLD (Styled Layer Descriptor) is the XML standard GeoServer uses to say how each layer is drawn.
    An SLD is nested from the whole style down to a single symbol, and each level has one clear job.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe the SLD structure</li>
    <li>Write a polygon symbolizer</li>
    <li>Upload and attach a style</li>
</ul>

<h3>Visual Guide: How an SLD is Organised</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Style</div>
        <div class="gx-body">One SLD file</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">FeatureTypeStyle</div>
        <div class="gx-body">Groups rules</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Rule</div>
        <div class="gx-body">Filter + scale</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Symbolizer</div>
        <div class="gx-body">Fill, line, text</div>
    </div>
</div>
<div class="gx-caption">
    Style &rarr; FeatureTypeStyle &rarr; Rule &rarr; Symbolizer
</div>

<h3>A polygon symbolizer</h3>
<p>A symbolizer is the part of a style that actually draws features; this one fills polygons with a colour and outlines them in white.</p>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    &lt;PolygonSymbolizer&gt;<br>
    &nbsp;&nbsp;&lt;Fill&gt;<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&lt;CssParameter name="fill"&gt;#3C8DAD&lt;/CssParameter&gt;<br>
    &nbsp;&nbsp;&lt;/Fill&gt;<br>
    &nbsp;&nbsp;&lt;Stroke&gt;<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&lt;CssParameter name="stroke"&gt;#FFFFFF&lt;/CssParameter&gt;<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&lt;CssParameter name="stroke-width"&gt;1&lt;/CssParameter&gt;<br>
    &nbsp;&nbsp;&lt;/Stroke&gt;<br>
    &lt;/PolygonSymbolizer&gt;
</div>

<h3>Symbolizers and scale</h3>
<ul>
    <li>Symbolizers: Point, Line, Polygon, Text (labels, with a PropertyName) and Raster.</li>
    <li>Upload under Data > Styles > Add a new style, then attach it to a layer.</li>
    <li>Use MinScaleDenominator and MaxScaleDenominator for scale rules; GeoServer also supports CSS, YSLD and MBStyle (some need extensions).</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Start from a built-in style, change one thing at a time and re-check the preview.</p>
</div>
HTML;

echo $topic_11_8;
?>