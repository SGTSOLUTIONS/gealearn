<?php
// Topic 10.6: JavaScript for Web GIS
$topic_10_6 = <<<'HTML'
<p>JavaScript makes the page interactive: it builds the map, loads data and reacts to the user.</p>

<h3>Learning goals</h3>
<ul>
    <li>Use variables and arrays</li>
    <li>Find page elements</li>
    <li>Load data with fetch</li>
</ul>



<h3>JavaScript you will use most</h3>
<p>A handful of language features cover most Web GIS work: storing values, working on lists and loading data asynchronously.</p>

<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">const / let</div>
        <div class="gx-body">
            <p>Variables.</p>
        </div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">filter / map</div>
        <div class="gx-body">
            <p>Work on arrays.</p>
        </div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">getElementById</div>
        <div class="gx-body">
            <p>Find page elements.</p>
        </div>
    </div>
    <div class="gx-card gx-c4">
        <div class="gx-head">fetch / then</div>
        <div class="gx-body">
            <p>Load data asynchronously.</p>
        </div>
    </div>
</div>
<h3>A small data example</h3>
<p>This code filters an array of wards, writes the number of results into the page, and shows the pattern used to load data from a URL with fetch.</p>

<div style="background:#1e293b; color:#fff; border-radius:8px; overflow:hidden; margin:15px 0;">
    <div style="background:#29384d; padding:10px 15px; font-size:13px;">map.js</div>
    <pre style="padding:16px; margin:0; white-space:pre-wrap; font-size:13px; line-height:1.5; color:#f1f5f9;"><code>const wards = [{name:'A', pop:5400}];
const big = wards.filter(w =&gt; w.pop &gt; 5000);
document.getElementById('n').textContent = big.length;
fetch(url).then(r =&gt; r.json());</code></pre>
</div>
<h3>Terms to know</h3>
<p>These terms appear in almost every web map script, so it helps to know exactly what each one means before you start building maps with JavaScript.</p>
<ul>
    <li><strong>const</strong> is for values that never change and <strong>let</strong> for values that do; an array is an ordered list such as a list of features.</li>
    <li>An event is something that happens, such as a click: map.on('click', fn) reacts to it.</li>
    <li>Asynchronous code waits for data without freezing the page; read errors in the browser console (F12).</li>
</ul>

<div style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Keep the browser console open (F12) while you develop.</p>
</div>
HTML;
echo $topic_10_6;
?>