<?php
// Topic 16.7: Perform Spatial Joins
$topic_16_7 = <<<'HTML'
<p>Join attributes by location copies attributes from one layer to another using their position.</p>

<h3>Learning goals</h3>
<ul>
    <li>Prepare points and polygons</li>
    <li>Run a join by location</li>
    <li>Count features per polygon</li>
</ul>

<h3>Visual Guide: Schools counted per ward</h3>
<img src="/images/joins.jpeg" alt="Schools counted per ward" style="width:100%; height:auto; display:block;">

<h3>Adding ward names to schools</h3>
<ol>
    <li>Load the points (schools) and the polygons (wards) in the same CRS.</li>
    <li>Open Vector &gt; Data Management Tools &gt; Join Attributes by Location.</li>
    <li>Base layer = schools, join layer = wards, geometric predicate = intersect.</li>
    <li>Choose the ward fields to copy, then run the tool.</li>
    <li>Open the result's attribute table: every school carries its ward name.</li>
    <li>To count schools per ward, run Join Attributes by Location (Summary) on the wards layer.</li>
</ol>

<h3>Parts of a spatial join</h3>
<p>Every join needs two layers and a rule for matching them.</p>
<ul>
    <li><strong>Base layer:</strong> The layer that receives the new attributes.</li>
    <li><strong>Join layer:</strong> The layer that supplies the attributes.</li>
    <li><strong>Predicate:</strong> The rule, such as intersect or within.</li>
    <li><strong>Summary:</strong> Counts or sums features inside each polygon.</li>
</ul>

<h3>Checking the result</h3>
<p>A join can quietly lose or repeat features, so always compare the counts.</p>
<ul>
    <li>A point on a ward boundary can match two wards, which creates a repeated feature.</li>
    <li>Both layers must use the same CRS, or no features will match.</li>
</ul>

<h3>Choosing the join type</h3>
<ul>
    <li><strong>One-to-one or one-to-many:</strong> One-to-one keeps the first match only. One-to-many repeats the base feature for every match.</li>
    <li><strong>Within or intersects:</strong> Within needs the whole feature inside the polygon, while intersects needs only a touch. Choose the rule that fits your question.</li>
    <li><strong>Common uses:</strong> Typical uses are counting schools per ward or adding the zone name to each property. It replaces manual lookup.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Compare feature counts before and after the join: a lost or doubled feature means a problem.</p>
</div>
HTML;
echo $topic_16_7;
?>
