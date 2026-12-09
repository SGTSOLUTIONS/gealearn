<?php
// Topic 13.17: Revenue GIS
$topic_13_17 = <<<'HTML'
<p>Revenue GIS integrates spatial data with financial information to manage land revenue, taxes, and government income. It helps administrators visualize revenue distribution and identify areas with poor collection rates.</p>

<h3>Learning goals</h3>
<ul>
    <li>Link revenue data to maps</li>
    <li>Analyze collection rates</li>
    <li>Report on spatial revenue</li>
</ul>

<h3>Mapping revenue collection</h3>
<p>These simple steps show how the work is done, in order from start to finish.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">steps.txt</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>1. Import the revenue database
2. Join the data to ward polygons
3. Create a choropleth map
4. Analyse areas with low collection
5. Generate a summary report</code></pre>
</div>

<h3>Revenue metrics</h3>
<p>Visualizing different financial metrics helps identify trends and problems.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Total assessed</div>
        <div style="padding:15px; text-align:center;">
            <p>The expected revenue.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Total collected</div>
        <div style="padding:15px; text-align:center;">
            <p>Actual money received.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Arrears</div>
        <div style="padding:15px; text-align:center;">
            <p>Unpaid taxes from past years.</p>
        </div>
    </div>
    <div style="border:1px solid #7c3aed; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#7c3aed; color:white; padding:12px; font-weight:bold; text-align:center;">Collection rate</div>
        <div style="padding:15px; text-align:center;">
            <p>Collected divided by assessed.</p>
        </div>
    </div>
</div>

<h3>Visualizing revenue</h3>
<p>Maps make it easy for decision-makers to see which areas need attention.</p>
<ul>
    <li>Use red colours to highlight wards with low collection rates or high arrears.</li>
    <li>Drill down from the ward level to individual property tax records.</li>
    <li>Compare revenue maps with infrastructure maps to see if funds are distributed fairly.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Use spatial joins to automatically calculate the total revenue for each administrative zone.</p>
</div>
HTML;
echo $topic_13_17;
?>