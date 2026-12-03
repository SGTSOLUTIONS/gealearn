<?php
// Topic 7.11: Multi-Criteria Decision Analysis
$topic_7_11 = <<<'HTML'
<p>
    MCDA assigns weights to criteria so site selection and suitability scores reflect priorities.
    AHP derives normalized weights from pairwise comparisons and checks consistency (CR &lt; 0.1).
    Weighted linear combination sums weighted factor layers and tests results with sensitivity checks.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain MCDA and weights</li>
    <li>Read an AHP pairwise matrix</li>
    <li>Apply a weighted linear combination</li>
    <li>Run a sensitivity check</li>
</ul>

<h3>Visual Guide: AHP Pairwise Weights to Weighted Score</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Pairwise (1&ndash;9)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Compare Slope, Road &amp; Land use</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Weights Sum=1</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Slope 65%, Road 23%, Land use 12%</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 CR Check</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Consistency Ratio must be &lt; 0.1</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Linear Sum</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Suitability = &Sigma;(w<sub>i</sub> &times; x<sub>i</sub>)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Sensitivity</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Test weight shifts &amp; rank stability</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Standardize factor scores first &rarr; Keep CR &lt; 0.10 &rarr; Mask hard constraints separately &rarr;
</div>

<h3>MCDA steps at a glance</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Stage</th>
            <th style="padding:10px; text-align:left;">Purpose</th>
            <th style="padding:10px; text-align:left;">Key Check</th>
        </tr>
        <tr><td style="padding:10px;">Criterion Standardization</td><td style="padding:10px;">Put slope, distance, and land-use rasters on a common scale</td><td style="padding:10px;">Higher values consistently mean higher suitability</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">AHP Weighting</td><td style="padding:10px;">Compute relative weights from pairwise importance ratings</td><td style="padding:10px;">Weights sum to 1.00 and CR &lt; 0.10</td></tr>
        <tr><td style="padding:10px;">Weighted Linear Combination</td><td style="padding:10px;">Combine standardized factors multiplied by their weights</td><td style="padding:10px;">Apply boolean constraints/masks without distorting scores</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Sensitivity Analysis</td><td style="padding:10px;">Vary weights to see if candidate sites or ranks change</td><td style="padding:10px;">Identify criteria that swing top locations</td></tr>
    </table>
</div>

<h3>Key takeaways</h3>
<ul>
    <li>Standardize criteria onto a common scale (such as 0&ndash;1 or 1&ndash;10) before multiplying by weights.</li>
    <li>If the Consistency Ratio (CR) is 0.10 or higher, revise pairwise judgments before computing final suitability.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Run a sensitivity check by shifting weights &plusmn;10%&ndash;20% to verify whether your top-ranked sites stay stable.</p>
</div>
HTML;

echo $topic_7_11;
?>