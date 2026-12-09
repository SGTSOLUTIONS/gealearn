<?php
// Topic 10.21: GIS Dashboard Development
$topic_10_21 = <<<'HTML'
<p>A GIS dashboard pairs a map with charts, counts and filters so that a decision maker sees the map and its numbers together.</p>

<h3>Learning goals</h3>
<ul>
    <li>Plan a dashboard layout</li>
    <li>Link charts and the map</li>
    <li>Keep the dashboard fast</li>
</ul>


<h3>Dashboard parts</h3>
<p>A dashboard adds a few standard parts around the map so that the user can see the map, its numbers and the controls in one view.</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #245b83; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#245b83; color:white; padding:12px; font-weight:bold; text-align:center;">Map</div>
        <div style="padding:15px; text-align:center;">
            <p>The spatial view.</p>
        </div>
    </div>
    <div style="border:1px solid #198754; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#198754; color:white; padding:12px; font-weight:bold; text-align:center;">Charts</div>
        <div style="padding:15px; text-align:center;">
            <p>Counts and summaries.</p>
        </div>
    </div>
    <div style="border:1px solid #b45309; border-radius:8px; overflow:hidden; background:#f5f8fc;">
        <div style="background:#b45309; color:white; padding:12px; font-weight:bold; text-align:center;">Filters</div>
        <div style="padding:15px; text-align:center;">
            <p>Reduce the data shown.</p>
        </div>
    </div>
</div>
<h3>A simple dashboard layout</h3>
<p>Most dashboards divide the screen into a large map area and a narrow side panel that holds the counts, charts and filters.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">dashboard.html</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.9; color:#f1f5f9;"><code>&lt;div class="dashboard"&gt;
  &lt;div id="map"&gt;&lt;/div&gt;
  &lt;aside&gt;
    &lt;div id="chart"&gt;&lt;/div&gt;
  &lt;/aside&gt;
&lt;/div&gt;</code></pre>
</div>

<h3>Making it work</h3>
<ul>
    <li>Keep one source of truth: a single filtered dataset should drive both the map and the charts.</li>
    <li>Update the map and charts from the same event, so they never show different numbers.</li>
    <li>Load aggregated numbers from the server; do not send thousands of raw features to the browser.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Design for the question the user is asking, not for every chart you could draw.</p>
</div>
HTML;
echo $topic_10_21;
?>