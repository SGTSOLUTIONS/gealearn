<?php
// Topic 14.14: Dashboard Development
$topic_14_14 = <<<'HTML'
<p>
    A dashboard shows key numbers, charts and a map together so users see the situation at a glance.
    Combine bars, lines and donuts for comparison and trend with an interactive map where clicking a feature filters the accompanying charts.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Design high-impact KPI cards alongside linked charts and maps</li>
    <li>Synchronise filters across spatial and non-spatial widgets</li>
    <li>Pre-aggregate summary figures on the server for speed</li>
</ul>

<h3>Visual Guide: Dashboard Layout Structure</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 KPI Cards</div>
        <div class="gx-body">12,480 properties &middot; 4.2M due &middot; 78% collected</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Bar Chart</div>
        <div class="gx-body">Arrears by ward (W1-W5)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Interactive Map</div>
        <div class="gx-body">Click features to filter charts</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Donut &amp; Filters</div>
        <div class="gx-body">78% collection &amp; date/ward filters</div>
    </div>
</div>
<div class="gx-caption">
    KPI &rarr; Chart &rarr; Map &rarr; Filters
</div>

<h3>Global filters</h3>
<ul>
    <li><strong>KPI cards:</strong> Highlight a few headline figures at the top, such as total properties (12,480), tax due (4.2 M), collected (78%) and arrears (22%).</li>
    <li><strong>Charts and linked map:</strong> Combine bars, lines and donuts for comparison and trend with an interactive map where clicking a feature filters the accompanying charts.</li>
    <li><strong>Global filters:</strong> Provide ward, date range and category filters that update every widget on the screen simultaneously.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Pre-aggregate summary figures on the server rather than calculating them in the browser to keep the dashboard fast.</p>
</div>
HTML;

echo $topic_14_14;
?>