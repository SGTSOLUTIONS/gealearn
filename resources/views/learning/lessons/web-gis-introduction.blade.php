<?php
// Topic 10.1: Web GIS Introduction
$topic_10_1 = <<<'HTML'
<p>Web GIS puts maps and spatial analysis in a web browser, so many people can use shared data without installing GIS software. It connects a browser client, a web server, and a spatial database to deliver live, interactive maps.</p>

<h3>Learning goals</h3>
<ul>
    <li>Say what Web GIS is</li>
    <li>Name its main parts</li>
    <li>Compare desktop and Web GIS</li>
</ul>

<h3>A first web map</h3>
<p>This short page builds a Leaflet map inside a browser: a div holds the map and a few lines of JavaScript centre it on a chosen place.</p>

<div style="background:#1e1e1e; color:#d4d4d4; border-radius:6px; padding:12px; font-family:'Courier New', monospace; font-size:13px; overflow-x:auto; margin:15px 0;">
    <div style="color:#6a9955; margin-bottom:6px;">index.html</div>
    <div>&lt;<span style="color:#569cd6;">div</span> id=<span style="color:#ce9178;">"map"</span>&gt;&lt;/<span style="color:#569cd6;">div</span>&gt;</div>
    <div>&lt;<span style="color:#569cd6;">script</span>&gt;</div>
    <div><span style="color:#569cd6;">const</span> map = <span style="color:#dcdcaa;">L.map</span>(<span style="color:#ce9178;">'map'</span>);</div>
    <div>map.<span style="color:#dcdcaa;">setView</span>([<span style="color:#b5cea8;">13.08</span>, <span style="color:#b5cea8;">80.27</span>], <span style="color:#b5cea8;">11</span>);</div>
    <div>&lt;/<span style="color:#569cd6;">script</span>&gt;</div>
</div>

<h3>Desktop GIS vs Web GIS</h3>
<p>Desktop GIS is an installed program used by one person, while Web GIS runs in the browser as a shared service for many users at once.</p>

<div style="border-radius:8px; overflow-x:auto; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Criteria</th>
            <th style="padding:10px; text-align:left;">Desktop GIS</th>
            <th style="padding:10px; text-align:left;">Web GIS</th>
        </tr>
        <tr><td style="padding:10px;">Users</td><td style="padding:10px;">One</td><td style="padding:10px;">Many</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Install</td><td style="padding:10px;">Needed</td><td style="padding:10px;">None</td></tr>
        <tr><td style="padding:10px;">Data</td><td style="padding:10px;">Local files</td><td style="padding:10px;">Shared server</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Updates</td><td style="padding:10px;">Manual</td><td style="padding:10px;">Live</td></tr>
    </table>
</div>

<h3>Parts and skills</h3>
<p>A Web GIS is built from a few cooperating parts, and a small set of web skills is enough to build and run one, from the first page to the live service.</p>
<ul>
    <li><strong>Parts</strong> – a browser client, a web server, a spatial database and often a map server.</li>
    <li><strong>Skills</strong> – HTML, CSS, JavaScript, a server language such as PHP, and SQL.</li>
    <li>Desktop GIS stays best for heavy analysis; Web GIS is best for sharing and simple tools.</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Start with a small web map that shows one layer, then add features step by step.</p>
</div>
HTML;
echo $topic_10_1;
?>