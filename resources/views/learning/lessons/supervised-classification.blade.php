<p>
    In supervised classification you give the software labelled training samples, and it learns to label all the other pixels.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe the four steps</li>
    <li>Explain training samples</li>
    <li>Name common algorithms</li>
    <li>Measure accuracy</li>
</ul>

<h3>Visual Guide: Supervised Classification Steps</h3>
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 18%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Samples</div>
        <div style="padding: 8px; background: #fff; flex: 1;">Draw polygons for each class</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Train</div>
        <div style="padding: 8px; background: #fff; flex: 1;">Algorithm learns class signatures</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Classify</div>
        <div style="padding: 8px; background: #fff; flex: 1;">Every pixel gets a label</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Assess</div>
        <div style="padding: 8px; background: #fff; flex: 1;">Confusion matrix, overall accuracy</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Map</div>
        <div style="padding: 8px; background: #fff; flex: 1;">Final thematic map</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Label &rarr; Learn &rarr; Apply &rarr; Verify &rarr;
</div>

<p>
    The diagram shows the supervised workflow. You provide training samples for each class, the algorithm learns the spectral signatures, and then classifies the rest of the image. Accuracy is measured using separate validation points in a confusion matrix.
</p>

<h3>Algorithms, accuracy and problems</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Algorithms</td><td style="padding:10px;">Maximum Likelihood, Minimum Distance, Random Forest, Support Vector Machine</td></tr>
        <tr><td style="padding:10px;">Accuracy</td><td style="padding:10px;">Overall accuracy and kappa from a confusion matrix</td></tr>
        <tr><td style="padding:10px;">Common problems</td><td style="padding:10px;">Mixed pixels; similar classes such as bare soil and built-up</td></tr>
    </table>
</div>

<h3>Training samples</h3>
<ul>
    <li>Polygons or points of known land cover drawn on the image for each class.</li>
    <li>Enough samples to cover the variety of each class, spread across the area rather than in one patch.</li>
    <li>Separate validation points are used to measure accuracy.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep training and validation samples separate; testing on the training samples gives inflated accuracy.</p>
</div>