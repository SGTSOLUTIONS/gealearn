<p>
    Overlay analysis stacks two layers and combines their geometry and attributes into a new layer.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the five core overlay tools</li>
    <li>Choose the right tool for a question</li>
    <li>Prepare inputs for overlay</li>
    <li>Explain Difference and Symmetrical Difference</li>
</ul>

<h3>The five core tools</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Clip</div>
        <div class="gx-body">A cut by B.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Intersection</div>
        <div class="gx-body">Overlap only.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Union</div>
        <div class="gx-body">A and B together.</div>
    </div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Difference</div>
        <div class="gx-body">A minus B: keeps the part of A outside B (an erase).</div>
    </div>
    <div class="gx-card gx-c5">
        <div class="gx-head">Sym. Difference</div>
        <div class="gx-body">The parts of A and B that do not overlap.</div>
    </div>
</div>

<h3>Using overlay tools</h3>
<ul>
    <li>Find them under Vector &gt; Geoprocessing Tools.</li>
    <li>Choose by the question: keep inside, keep all, or remove.</li>
    <li>Inputs need the same CRS and valid geometry; run Check Validity first.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Run Check Validity (Module 4) first – invalid geometry is the main cause of failed overlays.</p>
</div>