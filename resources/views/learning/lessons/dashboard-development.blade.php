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
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 KPI Cards</div>
        <div style="padding: 6px; background: #fff; flex: 1;">12,480 properties &middot; 4.2M due &middot; 78% collected</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Bar Chart</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Arrears by ward (W1-W5)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Interactive Map</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Click features to filter charts</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Donut &amp; Filters</div>
        <div style="padding: 6px; background: #fff; flex: 1;">78% collection &amp; date/ward filters</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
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