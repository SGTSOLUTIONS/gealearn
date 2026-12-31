<?php
// Topic 16.14: Create a GIS Dashboard
$topic_16_14 = <<<'HTML'
<p>A dashboard combines a map, charts and key numbers so users can see the status of a project quickly.</p>
<P>HJKK</P>
<h3>Learning goals</h3>
<ul>
    <li>Choose the questions to answer</li>
    <li>Place KPI cards, chart and map</li>
    <li>Add filters</li>
</ul>

<h3>Visual Guide: Dashboard layout</h3>
<img src="/images/dashboard.jpeg" alt="gowsi" style="width:100%; height:auto; display:block;">


<h3>Building a dashboard</h3>
<ol>
    <li>List the questions the users must answer, e.g. how many properties, how much is due.</li>
    <li>Prepare the summary data (per ward) in the database or a CSV file.</li>
    <li>Place KPI cards across the top.</li>
    <li>Add a bar chart and a map that use the same data.</li>
    <li>Add filters (ward, date) that update every part together.</li>
    <li>Test on different screen sizes and with real data.</li>
</ol>

<h3>Dashboard parts</h3>
<p>Each part answers one clear question.</p>
<ul>
    <li><strong>KPI cards:</strong> A few key numbers at the top.</li>
    <li><strong>Bar chart:</strong> Compares values across wards.</li>
    <li><strong>Map:</strong> Shows where the values are high or low.</li>
    <li><strong>Filters:</strong> Ward and date controls for all parts.</li>
</ul>

<h3>Keeping the dashboard clear</h3>
<p>A dashboard works best when it stays focused.</p>
<ul>
    <li>Give each widget one question, and remove any that nobody uses.</li>
    <li>Put the most important number at the top left, where the eye starts.</li>
</ul>

<h3>Data, speed and screen sizes</h3>
<ul>
    <li><strong>Summary data:</strong> Summarise the data on the server instead of sending every record. This keeps the dashboard fast.</li>
    <li><strong>Linked views:</strong> Clicking a ward on the map can filter the charts. It helps users move from the overview to the detail.</li>
    <li><strong>Real data:</strong> Test with real numbers, because sample data hides long names and empty values.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Fewer, clearer widgets beat a crowded screen.</p>
</div>
HTML;
echo $topic_16_14;
?>