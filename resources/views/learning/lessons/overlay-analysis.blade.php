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
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Clip</div>
        <div style="padding:15px; font-size:14px;">A cut by B.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Intersection</div>
        <div style="padding:15px; font-size:14px;">Overlap only.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Union</div>
        <div style="padding:15px; font-size:14px;">A and B together.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#FF9800; color:white; padding:10px; font-weight:bold;">Difference</div>
        <div style="padding:15px; font-size:14px;">A minus B: keeps the part of A outside B (an erase).</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#6c757d; color:white; padding:10px; font-weight:bold;">Sym. Difference</div>
        <div style="padding:15px; font-size:14px;">The parts of A and B that do not overlap.</div>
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