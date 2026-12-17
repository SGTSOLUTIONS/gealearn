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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Samples</div>
        <div class="gx-body">Draw polygons for each class</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Train</div>
        <div class="gx-body">Algorithm learns class signatures</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Classify</div>
        <div class="gx-body">Every pixel gets a label</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Assess</div>
        <div class="gx-body">Confusion matrix, overall accuracy</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Map</div>
        <div class="gx-body">Final thematic map</div>
    </div>
</div>

<div class="gx-caption">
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