/* public/js/w3learn.js — code highlight + "Try it Yourself" (no backend needed) */
(function () {
    function esc(s) {
        return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function highlight(src) {
        var re = /(<!--[\s\S]*?-->)|<(\/?)([A-Za-z][\w-]*)([^<>]*?)(\/?)>/g;
        var out = '', last = 0, m;
        while ((m = re.exec(src))) {
            out += esc(src.slice(last, m.index));
            if (m[1]) {
                out += '<span class="c-cmt">' + esc(m[1]) + '</span>';
            } else {
                var attrs = esc(m[4]).replace(
                    /([\w:-]+)(=)("[^"]*"|'[^']*')/g,
                    '<span class="c-attr">$1</span>$2<span class="c-val">$3</span>'
                );
                out += '<span class="c-br">&lt;' + m[2] + '</span>' +
                       '<span class="c-tag">' + m[3] + '</span>' + attrs +
                       '<span class="c-br">' + m[5] + '&gt;</span>';
            }
            last = re.lastIndex;
        }
        return out + esc(src.slice(last));
    }

    function dedent(text) {
        var lines = text.replace(/^\s*\n/, '').replace(/\s+$/, '').split('\n');
        var min = Infinity;
        lines.forEach(function (l) {
            if (l.trim()) { min = Math.min(min, l.match(/^\s*/)[0].length); }
        });
        if (!isFinite(min)) { min = 0; }
        return lines.map(function (l) { return l.slice(min); }).join('\n');
    }

    // Wrap an element in a horizontally scrollable panel (styled by .w3-scroll-x).
    function wrapScroll(el) {
        var panel = document.createElement('div');
        panel.className = 'w3-scroll-x';
        el.parentNode.insertBefore(panel, el);
        panel.appendChild(el);
        return panel;
    }

    // Tables keep full width but scroll sideways instead of breaking the page on phones.
    // SVG diagrams keep a readable minimum size (see CSS) and pan sideways on small screens.
    function makeResponsive() {
        document.querySelectorAll('.w3-article table').forEach(function (t) {
            if (t.closest('.w3-scroll-x')) { return; }
            t.classList.add('w3-wrapped');
            wrapScroll(t);
        });

        document.querySelectorAll('.w3-article svg[viewBox]').forEach(function (svg) {
            if (svg.closest('.w3-scroll-x')) { return; }
            var pos = window.getComputedStyle(svg).position;
            if (pos === 'absolute' || pos === 'fixed') { return; }   // overlay graphics
            var vb = svg.viewBox && svg.viewBox.baseVal;
            if (!vb || vb.width <= 440) { return; }                  // small ones simply scale
            svg.setAttribute('data-vb', '');
            svg.style.setProperty('--svg-w', Math.round(vb.width));
            wrapScroll(svg);
        });
    }

    // Lessons contain inline-styled "flow" diagrams: a row of boxes joined by arrows (or a row of
    // chips). On phones every such diagram is shown as a vertical stack: one full-width box per
    // step with a down arrow between steps, so words are never squeezed or split.
    // On tablets (601-900px) a row is only stacked when it is cramped or overflows.
    // Re-checked on resize / rotation.
    var FLOW_CLASSES = ['w3-flow-stack', 'w3-grid-fit'];
    var SEPARATOR = /^[\s\u2192\u2190\u2194\u21D2\u27F6\u279C\u2794\u25B6\u25BA\u00BB\u203A>+\u2013\u2014-]{1,4}$/;
    var MOBILE = window.matchMedia('(max-width: 900px)');
    var PHONE = window.matchMedia('(max-width: 600px)');
    var MIN_BOX = 120;   // px: narrowest a text box may get before a tablet row is stacked

    function resetRow(el) {
        FLOW_CLASSES.forEach(function (c) { el.classList.remove(c); });
        [].forEach.call(el.children, function (child) { child.classList.remove('w3-flow-sep'); });
    }

    function fitLayouts() {
        var article = document.querySelector('.w3-article');
        if (!article) { return; }

        var rows = [].slice.call(article.querySelectorAll('div, ul, ol, section'));
        rows.forEach(resetRow);
        if (!MOBILE.matches) { return; }

        rows.forEach(function (el) {
            if (el.closest('.w3-scroll-x')) { return; }
            var cs = window.getComputedStyle(el);
            var isFlex = cs.display === 'flex' || cs.display === 'inline-flex';
            var isGrid = cs.display === 'grid' || cs.display === 'inline-grid';
            if (isGrid) {
                if (el.scrollWidth > el.clientWidth + 1) { el.classList.add('w3-grid-fit'); }
                return;
            }
            if (!isFlex || cs.flexDirection.indexOf('row') !== 0 || cs.flexWrap !== 'nowrap') { return; }

            var boxes = [], separators = 0;
            [].forEach.call(el.children, function (child) {
                var text = (child.textContent || '').trim();
                if (SEPARATOR.test(text) && !child.children.length) {
                    child.classList.add('w3-flow-sep');
                    separators++;
                } else {
                    boxes.push(child);
                }
            });
            if (boxes.length < 2) { resetRow(el); return; }

            var texty = boxes.every(function (b) { return (b.textContent || '').trim().length >= 15; });
            var overflowing = el.scrollWidth > el.clientWidth + 1;
            var cramped = boxes.some(function (b) {
                return b.getBoundingClientRect().width < MIN_BOX && (b.textContent || '').trim().length >= 15;
            });
            // A real flow diagram: arrows between boxes, or 3+ text boxes in a row.
            var isFlow = texty && (separators > 0 || boxes.length >= 3);

            if (overflowing || (texty && cramped) || (PHONE.matches && isFlow)) {
                el.classList.add('w3-flow-stack');
            } else {
                resetRow(el);
            }
        });
    }

    function onResize() {
        var timer;
        window.addEventListener('resize', function () {
            clearTimeout(timer);
            timer = setTimeout(fitLayouts, 120);
        });
        window.addEventListener('orientationchange', fitLayouts);
    }

    document.addEventListener('DOMContentLoaded', function () {
        makeResponsive();
        fitLayouts();
        onResize();
        if (document.fonts && document.fonts.ready) { document.fonts.ready.then(fitLayouts); }
        window.addEventListener('load', fitLayouts);

        document.querySelectorAll('.w3-article .example').forEach(function (box) {
            var holder = box.querySelector('.code');
            if (!holder) { return; }

            // Raw source: <script type="text/plain"> (preferred) or an escaped <pre>
            var scriptTag = holder.querySelector('script[type="text/plain"]');
            var preTag = holder.querySelector('pre');
            var src = scriptTag ? scriptTag.textContent : (preTag ? preTag.textContent : '');
            src = dedent(src);

            holder.innerHTML = '<pre>' + highlight(src) + '</pre>';
            holder.dataset.src = src;
        });

        document.querySelectorAll('.w3-article .tryit').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var box = btn.closest('.example');
                var holder = box && box.querySelector('.code');
                if (!holder) { return; }

                var code = holder.dataset.src || '';
                if (!/<html[\s>]/i.test(code)) {
                    code = '<!DOCTYPE html><html><head><meta charset="utf-8">' +
                           '<title>Try it Yourself</title></head><body>' + code + '</body></html>';
                }
                var w = window.open('', '_blank');
                if (w) { w.document.open(); w.document.write(code); w.document.close(); }
            });
        });
    });
})();
