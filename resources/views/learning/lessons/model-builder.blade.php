<?php
// Topic 7.18: Model Builder
$topic_7_18 = <<<'HTML'
<p>
    Model Builder visually links GIS inputs, processing algorithms, and outputs into a connected flow diagram.
    Descriptive labels, exposed parameters, and clean output selection make multi-step models easy to reuse and debug.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe the parts of a model</li>
    <li>Open the Graphical Modeler</li>
    <li>Save and reuse a model</li>
    <li>Run a model in batch</li>
</ul>
<h3>Visual Guide: Anatomy of a Visual GIS Model</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Inputs</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Rivers, distance, study area</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Algorithms</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Buffer, clip, dissolve steps</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Output</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Flood zone or target layer</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 .model3 Batch</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Reuse in Toolbox or run batch</div>
    </div>
</div>
<div style="margin: 15px 0; padding: 10px 14px; background: #f4f7fa; border-left: 4px solid #04AA6D; border-radius: 4px; font-family: monospace; font-size: 13px;">
    Inputs (Layers &amp; Numbers) &rarr; Algorithms (Buffer / Clip / Dissolve) &rarr; Outputs &rarr; Save .model3 &amp; Reuse / Batch
</div>

<h3>Parts of a Model</h3>
<p>
    A visual model connects inputs—such as river layers, study areas, or distances—to algorithms like buffer, clip, and dissolve.
    The linked steps produce target outputs such as a flood zone layer.
</p>

<h3>Working with Models</h3>
<p>
    Open the Graphical Modeler from Processing, save models as <code>.model3</code> files, and reuse them from the Processing Toolbox.
    Expose parameters for flexible inputs and right-click the model to execute as a batch process.
</p>



<h3>Working with models</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Where</td><td style="padding:10px;">Processing &rarr; Graphical Modeler</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Saved as</td><td style="padding:10px;"><code>.model3</code> file; appears in Processing Toolbox under Models</td></tr>
        <tr><td style="padding:10px;">Parameters &amp; Batch</td><td style="padding:10px;">Parameters adapt layers/distances; right-click model &rarr; Execute as Batch Process</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Name inputs clearly and test the model on a small dataset first.</p>
</div>
HTML;

echo $topic_7_18;
?>