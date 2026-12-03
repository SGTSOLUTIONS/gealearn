<?php
// Topic: Time-Series GIS
$topic_timeseries = <<<'HTML'
<p>
    Time-series GIS tracks how geographic features and measurements change across ordered timestamps, intervals, or periods. Proper date/time fields, time zones, and temporal granularity allow clean filtering, animation, and trend summaries. Consistent time steps prevent misleading comparisons across irregular reporting intervals.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Structure temporal attributes, timestamps, and time intervals</li>
    <li>Filter, step through, and animate time-enabled GIS layers</li>
    <li>Spot common time-series pitfalls like time zones and uneven gaps</li>
</ul>

<h3>Visual Guide: Structuring &amp; Exploring Temporal GIS Data</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Time Fields</div>
        <div style="padding: 6px; background: #fff; flex: 1;">ISO dates, start/end &amp; time zone</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Granularity</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Hourly, daily, monthly or annual bins</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Time Slice</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Filter window or step frame-by-frame</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Trend Check</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Compare periods &amp; flag missing gaps</div>
    </div>
</div>

<h3>Temporal data essentials</h3>
<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Element</th>
            <th style="padding:10px; text-align:left;">Role in Time-Series GIS</th>
            <th style="padding:10px; text-align:left;">Watch Out For</th>
        </tr>
        <tr><td style="padding:10px;">Instant vs. Interval</td><td style="padding:10px;">Single point in time vs. duration (start and end time)</td><td style="padding:10px;">Events with duration vanishing in narrow instant filters</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Time Zone / DST</td><td style="padding:10px;">Aligns observations collected across regions or clocks</td><td style="padding:10px;">Unlabeled local timestamps shifting daily patterns</td></tr>
        <tr><td style="padding:10px;">Sampling Cadence</td><td style="padding:10px;">Defines regular vs. irregular observations over time</td><td style="padding:10px;">Comparing 10-day and 30-day totals as raw sums</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Standardize timestamps to a clear time zone and check for missing dates before exporting animations or trend charts.</p>
</div>
HTML;

echo $topic_timeseries;
?>