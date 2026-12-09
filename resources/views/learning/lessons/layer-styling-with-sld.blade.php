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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">Style</div>
        <div style="padding: 6px; background: #fff; flex: 1;">One SLD file</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">FeatureTypeStyle</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Groups rules</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">Rule</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Filter + scale</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">Symbolizer</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Fill, line, text</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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