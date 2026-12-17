<?php
// Topic 14.1: GIS Project Planning
$topic_14_1 = <<<'HTML'
<p>
    Planning sets the goal, scope, team, schedule and risks of a GIS project before any building starts.
    Structure the work into plan, design, build, test and deploy, each with a deliverable and checkpoints such as design sign-off and go-live.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Define a clear project goal and agreed scope boundaries</li>
    <li>Structure project phases and milestones from Plan to Deploy</li>
    <li>Identify required resources and risk mitigation plans</li>
</ul>

<h3>Visual Guide: Project Schedule with Milestones</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Plan (W1)</div>
        <div class="gx-body">Define goal, scope, resources &amp; risks</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Design (W5)</div>
        <div class="gx-body">Architecture &amp; schema (design sign-off)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Build (W5-W9)</div>
        <div class="gx-body">Develop database, backend &amp; map</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Test &amp; Deploy (W12)</div>
        <div class="gx-body">Tests passed leading to go-live</div>
    </div>
</div>
<div class="gx-caption">
    Plan &rarr; Design &rarr; Build &rarr; Test/Deploy
</div>

<h3>Goal and Scope</h3>
<ul>
    <li><strong>Goal:</strong> Define one clear sentence on the problem the project solves.</li>
    <li><strong>Scope:</strong> Specify what is in and what is out; changes to scope are agreed, not assumed.</li>
    <li><strong>Resources and risks:</strong> Identify required people, data, software, hardware and budget, and note risks—such as missing data, unclear ownership or delays—each with a mitigation plan.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Plan in small releases: a working first version beats a perfect plan.</p>
</div>
HTML;

echo $topic_14_1;
?>