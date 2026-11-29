const __vite__mapDeps = (
    i,
    m = __vite__mapDeps,
    d = m.f ||
        (m.f = [
            "./swiper-Bdbi0viN.css",
            "./dist-HMIkRGkA.js",
            "./isObject-BCaOs5rp.js",
            "./simplebar-DjjyaRq1.css",
            "./tom-select-BCH2tHkZ.css",
            "./aos-PTugdkvS.css",
            "./fullcalendar-DwrQzLZE.js",
            "./082a16c4-BFAVUZYt.js",
            "./bee29119-Dl2C1xN2.js",
            "./5faae61c-Dc5HQfKi.js",
            "./349b9df4-Bs5-t5Rm.js",
            "./daygrid-CNzjUd1T.js",
            "./43779e97-CIqsTqR2.js",
            "./list-D_5f_79Y.js",
            "./interaction-DoxopU6V.js",
            "./skeleton-D1sxQNGB.css",
            "./theme-BJV93-DB.css",
        ]),
) => i.map((i) => d[i]);
var e = Object.create,
    t = Object.defineProperty,
    n = Object.getOwnPropertyDescriptor,
    r = Object.getOwnPropertyNames,
    i = Object.getPrototypeOf,
    a = Object.prototype.hasOwnProperty,
    o = (e, t) => () => (
        t || (e((t = { exports: {} }).exports, t), (e = null)),
        t.exports
    ),
    s = (e, n) => {
        let r = {};
        for (var i in e) t(r, i, { get: e[i], enumerable: !0 });
        return (n || t(r, Symbol.toStringTag, { value: `Module` }), r);
    },
    c = (e, i, o, s) => {
        if ((i && typeof i == `object`) || typeof i == `function`)
            for (var c = r(i), l = 0, u = c.length, d; l < u; l++)
                ((d = c[l]),
                    !a.call(e, d) &&
                        d !== o &&
                        t(e, d, {
                            get: ((e) => i[e]).bind(null, d),
                            enumerable: !(s = n(i, d)) || s.enumerable,
                        }));
        return e;
    },
    l = (n, r, o) => (
        (o = n == null ? {} : e(i(n))),
        c(
            r || !n || !n.__esModule || !a.call(n, `default`)
                ? t(o, `default`, { value: n, enumerable: !0 })
                : o,
            n,
        )
    );
(function () {
    let e = document.createElement(`link`).relList;
    if (e && e.supports && e.supports(`modulepreload`)) return;
    for (let e of document.querySelectorAll(`link[rel="modulepreload"]`)) n(e);
    new MutationObserver((e) => {
        for (let t of e)
            if (t.type === `childList`)
                for (let e of t.addedNodes)
                    e.tagName === `LINK` && e.rel === `modulepreload` && n(e);
    }).observe(document, { childList: !0, subtree: !0 });
    function t(e) {
        let t = {};
        return (
            e.integrity && (t.integrity = e.integrity),
            e.referrerPolicy && (t.referrerPolicy = e.referrerPolicy),
            (t.credentials =
                e.crossOrigin === `use-credentials`
                    ? `include`
                    : e.crossOrigin === `anonymous`
                      ? `omit`
                      : `same-origin`),
            t
        );
    }
    function n(e) {
        if (e.ep) return;
        e.ep = !0;
        let n = t(e);
        fetch(e.href, n);
    }
})();
var u = `bottom`,
    d = `right`,
    f = `left`,
    p = `auto`,
    m = [`top`, u, d, f],
    h = `start`,
    g = `clippingParents`,
    _ = `viewport`,
    v = `popper`,
    y = `reference`,
    b = m.reduce(function (e, t) {
        return e.concat([t + `-` + h, t + `-end`]);
    }, []),
    x = [].concat(m, [p]).reduce(function (e, t) {
        return e.concat([t, t + `-` + h, t + `-end`]);
    }, []),
    S = `beforeRead`,
    C = `read`,
    w = `afterRead`,
    T = `beforeMain`,
    E = `main`,
    D = `afterMain`,
    O = `beforeWrite`,
    k = `write`,
    A = `afterWrite`,
    j = [S, C, w, T, E, D, O, k, A];
function M(e) {
    return e ? (e.nodeName || ``).toLowerCase() : null;
}
function N(e) {
    if (e == null) return window;
    if (e.toString() !== `[object Window]`) {
        var t = e.ownerDocument;
        return (t && t.defaultView) || window;
    }
    return e;
}
function P(e) {
    return e instanceof N(e).Element || e instanceof Element;
}
function F(e) {
    return e instanceof N(e).HTMLElement || e instanceof HTMLElement;
}
function I(e) {
    return typeof ShadowRoot > `u`
        ? !1
        : e instanceof N(e).ShadowRoot || e instanceof ShadowRoot;
}
function ee(e) {
    var t = e.state;
    Object.keys(t.elements).forEach(function (e) {
        var n = t.styles[e] || {},
            r = t.attributes[e] || {},
            i = t.elements[e];
        F(i) &&
            M(i) &&
            (Object.assign(i.style, n),
            Object.keys(r).forEach(function (e) {
                var t = r[e];
                t === !1
                    ? i.removeAttribute(e)
                    : i.setAttribute(e, t === !0 ? `` : t);
            }));
    });
}
function te(e) {
    var t = e.state,
        n = {
            popper: {
                position: t.options.strategy,
                left: `0`,
                top: `0`,
                margin: `0`,
            },
            arrow: { position: `absolute` },
            reference: {},
        };
    return (
        Object.assign(t.elements.popper.style, n.popper),
        (t.styles = n),
        t.elements.arrow && Object.assign(t.elements.arrow.style, n.arrow),
        function () {
            Object.keys(t.elements).forEach(function (e) {
                var r = t.elements[e],
                    i = t.attributes[e] || {},
                    a = Object.keys(
                        t.styles.hasOwnProperty(e) ? t.styles[e] : n[e],
                    ).reduce(function (e, t) {
                        return ((e[t] = ``), e);
                    }, {});
                F(r) &&
                    M(r) &&
                    (Object.assign(r.style, a),
                    Object.keys(i).forEach(function (e) {
                        r.removeAttribute(e);
                    }));
            });
        }
    );
}
var ne = {
    name: `applyStyles`,
    enabled: !0,
    phase: `write`,
    fn: ee,
    effect: te,
    requires: [`computeStyles`],
};
function L(e) {
    return e.split(`-`)[0];
}
var R = Math.max,
    re = Math.min,
    ie = Math.round;
function ae() {
    var e = navigator.userAgentData;
    return e != null && e.brands && Array.isArray(e.brands)
        ? e.brands
              .map(function (e) {
                  return e.brand + `/` + e.version;
              })
              .join(` `)
        : navigator.userAgent;
}
function oe() {
    return !/^((?!chrome|android).)*safari/i.test(ae());
}
function z(e, t, n) {
    (t === void 0 && (t = !1), n === void 0 && (n = !1));
    var r = e.getBoundingClientRect(),
        i = 1,
        a = 1;
    t &&
        F(e) &&
        ((i = (e.offsetWidth > 0 && ie(r.width) / e.offsetWidth) || 1),
        (a = (e.offsetHeight > 0 && ie(r.height) / e.offsetHeight) || 1));
    var o = (P(e) ? N(e) : window).visualViewport,
        s = !oe() && n,
        c = (r.left + (s && o ? o.offsetLeft : 0)) / i,
        l = (r.top + (s && o ? o.offsetTop : 0)) / a,
        u = r.width / i,
        d = r.height / a;
    return {
        width: u,
        height: d,
        top: l,
        right: c + u,
        bottom: l + d,
        left: c,
        x: c,
        y: l,
    };
}
function se(e) {
    var t = z(e),
        n = e.offsetWidth,
        r = e.offsetHeight;
    return (
        Math.abs(t.width - n) <= 1 && (n = t.width),
        Math.abs(t.height - r) <= 1 && (r = t.height),
        { x: e.offsetLeft, y: e.offsetTop, width: n, height: r }
    );
}
function ce(e, t) {
    var n = t.getRootNode && t.getRootNode();
    if (e.contains(t)) return !0;
    if (n && I(n)) {
        var r = t;
        do {
            if (r && e.isSameNode(r)) return !0;
            r = r.parentNode || r.host;
        } while (r);
    }
    return !1;
}
function B(e) {
    return N(e).getComputedStyle(e);
}
function le(e) {
    return [`table`, `td`, `th`].indexOf(M(e)) >= 0;
}
function V(e) {
    return ((P(e) ? e.ownerDocument : e.document) || window.document)
        .documentElement;
}
function ue(e) {
    return M(e) === `html`
        ? e
        : e.assignedSlot || e.parentNode || (I(e) ? e.host : null) || V(e);
}
function de(e) {
    return !F(e) || B(e).position === `fixed` ? null : e.offsetParent;
}
function fe(e) {
    var t = /firefox/i.test(ae());
    if (/Trident/i.test(ae()) && F(e) && B(e).position === `fixed`) return null;
    var n = ue(e);
    for (I(n) && (n = n.host); F(n) && [`html`, `body`].indexOf(M(n)) < 0; ) {
        var r = B(n);
        if (
            r.transform !== `none` ||
            r.perspective !== `none` ||
            r.contain === `paint` ||
            [`transform`, `perspective`].indexOf(r.willChange) !== -1 ||
            (t && r.willChange === `filter`) ||
            (t && r.filter && r.filter !== `none`)
        )
            return n;
        n = n.parentNode;
    }
    return null;
}
function pe(e) {
    for (var t = N(e), n = de(e); n && le(n) && B(n).position === `static`; )
        n = de(n);
    return n &&
        (M(n) === `html` || (M(n) === `body` && B(n).position === `static`))
        ? t
        : n || fe(e) || t;
}
function me(e) {
    return [`top`, `bottom`].indexOf(e) >= 0 ? `x` : `y`;
}
function he(e, t, n) {
    return R(e, re(t, n));
}
function ge(e, t, n) {
    var r = he(e, t, n);
    return r > n ? n : r;
}
function _e() {
    return { top: 0, right: 0, bottom: 0, left: 0 };
}
function ve(e) {
    return Object.assign({}, _e(), e);
}
function ye(e, t) {
    return t.reduce(function (t, n) {
        return ((t[n] = e), t);
    }, {});
}
var be = function (e, t) {
    return (
        (e =
            typeof e == `function`
                ? e(Object.assign({}, t.rects, { placement: t.placement }))
                : e),
        ve(typeof e == `number` ? ye(e, m) : e)
    );
};
function xe(e) {
    var t,
        n = e.state,
        r = e.name,
        i = e.options,
        a = n.elements.arrow,
        o = n.modifiersData.popperOffsets,
        s = L(n.placement),
        c = me(s),
        l = [`left`, `right`].indexOf(s) >= 0 ? `height` : `width`;
    if (a && o) {
        var p = be(i.padding, n),
            m = se(a),
            h = c === `y` ? `top` : f,
            g = c === `y` ? u : d,
            _ =
                n.rects.reference[l] +
                n.rects.reference[c] -
                o[c] -
                n.rects.popper[l],
            v = o[c] - n.rects.reference[c],
            y = pe(a),
            b = y ? (c === `y` ? y.clientHeight || 0 : y.clientWidth || 0) : 0,
            x = _ / 2 - v / 2,
            S = p[h],
            C = b - m[l] - p[g],
            w = b / 2 - m[l] / 2 + x,
            T = he(S, w, C),
            E = c;
        n.modifiersData[r] =
            ((t = {}), (t[E] = T), (t.centerOffset = T - w), t);
    }
}
function Se(e) {
    var t = e.state,
        n = e.options.element,
        r = n === void 0 ? `[data-popper-arrow]` : n;
    r != null &&
        ((typeof r == `string` &&
            ((r = t.elements.popper.querySelector(r)), !r)) ||
            (ce(t.elements.popper, r) && (t.elements.arrow = r)));
}
var Ce = {
    name: `arrow`,
    enabled: !0,
    phase: `main`,
    fn: xe,
    effect: Se,
    requires: [`popperOffsets`],
    requiresIfExists: [`preventOverflow`],
};
function we(e) {
    return e.split(`-`)[1];
}
var Te = { top: `auto`, right: `auto`, bottom: `auto`, left: `auto` };
function Ee(e, t) {
    var n = e.x,
        r = e.y,
        i = t.devicePixelRatio || 1;
    return { x: ie(n * i) / i || 0, y: ie(r * i) / i || 0 };
}
function De(e) {
    var t,
        n = e.popper,
        r = e.popperRect,
        i = e.placement,
        a = e.variation,
        o = e.offsets,
        s = e.position,
        c = e.gpuAcceleration,
        l = e.adaptive,
        p = e.roundOffsets,
        m = e.isFixed,
        h = o.x,
        g = h === void 0 ? 0 : h,
        _ = o.y,
        v = _ === void 0 ? 0 : _,
        y = typeof p == `function` ? p({ x: g, y: v }) : { x: g, y: v };
    ((g = y.x), (v = y.y));
    var b = o.hasOwnProperty(`x`),
        x = o.hasOwnProperty(`y`),
        S = f,
        C = `top`,
        w = window;
    if (l) {
        var T = pe(n),
            E = `clientHeight`,
            D = `clientWidth`;
        if (
            (T === N(n) &&
                ((T = V(n)),
                B(T).position !== `static` &&
                    s === `absolute` &&
                    ((E = `scrollHeight`), (D = `scrollWidth`))),
            (T = T),
            i === `top` || ((i === `left` || i === `right`) && a === `end`))
        ) {
            C = u;
            var O =
                m && T === w && w.visualViewport
                    ? w.visualViewport.height
                    : T[E];
            ((v -= O - r.height), (v *= c ? 1 : -1));
        }
        if (i === `left` || ((i === `top` || i === `bottom`) && a === `end`)) {
            S = d;
            var k =
                m && T === w && w.visualViewport
                    ? w.visualViewport.width
                    : T[D];
            ((g -= k - r.width), (g *= c ? 1 : -1));
        }
    }
    var A = Object.assign({ position: s }, l && Te),
        j = p === !0 ? Ee({ x: g, y: v }, N(n)) : { x: g, y: v };
    if (((g = j.x), (v = j.y), c)) {
        var M;
        return Object.assign(
            {},
            A,
            ((M = {}),
            (M[C] = x ? `0` : ``),
            (M[S] = b ? `0` : ``),
            (M.transform =
                (w.devicePixelRatio || 1) <= 1
                    ? `translate(` + g + `px, ` + v + `px)`
                    : `translate3d(` + g + `px, ` + v + `px, 0)`),
            M),
        );
    }
    return Object.assign(
        {},
        A,
        ((t = {}),
        (t[C] = x ? v + `px` : ``),
        (t[S] = b ? g + `px` : ``),
        (t.transform = ``),
        t),
    );
}
function Oe(e) {
    var t = e.state,
        n = e.options,
        r = n.gpuAcceleration,
        i = r === void 0 || r,
        a = n.adaptive,
        o = a === void 0 || a,
        s = n.roundOffsets,
        c = s === void 0 || s,
        l = {
            placement: L(t.placement),
            variation: we(t.placement),
            popper: t.elements.popper,
            popperRect: t.rects.popper,
            gpuAcceleration: i,
            isFixed: t.options.strategy === `fixed`,
        };
    (t.modifiersData.popperOffsets != null &&
        (t.styles.popper = Object.assign(
            {},
            t.styles.popper,
            De(
                Object.assign({}, l, {
                    offsets: t.modifiersData.popperOffsets,
                    position: t.options.strategy,
                    adaptive: o,
                    roundOffsets: c,
                }),
            ),
        )),
        t.modifiersData.arrow != null &&
            (t.styles.arrow = Object.assign(
                {},
                t.styles.arrow,
                De(
                    Object.assign({}, l, {
                        offsets: t.modifiersData.arrow,
                        position: `absolute`,
                        adaptive: !1,
                        roundOffsets: c,
                    }),
                ),
            )),
        (t.attributes.popper = Object.assign({}, t.attributes.popper, {
            "data-popper-placement": t.placement,
        })));
}
var ke = {
        name: `computeStyles`,
        enabled: !0,
        phase: `beforeWrite`,
        fn: Oe,
        data: {},
    },
    Ae = { passive: !0 };
function je(e) {
    var t = e.state,
        n = e.instance,
        r = e.options,
        i = r.scroll,
        a = i === void 0 || i,
        o = r.resize,
        s = o === void 0 || o,
        c = N(t.elements.popper),
        l = [].concat(t.scrollParents.reference, t.scrollParents.popper);
    return (
        a &&
            l.forEach(function (e) {
                e.addEventListener(`scroll`, n.update, Ae);
            }),
        s && c.addEventListener(`resize`, n.update, Ae),
        function () {
            (a &&
                l.forEach(function (e) {
                    e.removeEventListener(`scroll`, n.update, Ae);
                }),
                s && c.removeEventListener(`resize`, n.update, Ae));
        }
    );
}
var Me = {
        name: `eventListeners`,
        enabled: !0,
        phase: `write`,
        fn: function () {},
        effect: je,
        data: {},
    },
    Ne = { left: `right`, right: `left`, bottom: `top`, top: `bottom` };
function Pe(e) {
    return e.replace(/left|right|bottom|top/g, function (e) {
        return Ne[e];
    });
}
var Fe = { start: `end`, end: `start` };
function Ie(e) {
    return e.replace(/start|end/g, function (e) {
        return Fe[e];
    });
}
function Le(e) {
    var t = N(e);
    return { scrollLeft: t.pageXOffset, scrollTop: t.pageYOffset };
}
function Re(e) {
    return z(V(e)).left + Le(e).scrollLeft;
}
function ze(e, t) {
    var n = N(e),
        r = V(e),
        i = n.visualViewport,
        a = r.clientWidth,
        o = r.clientHeight,
        s = 0,
        c = 0;
    if (i) {
        ((a = i.width), (o = i.height));
        var l = oe();
        (l || (!l && t === `fixed`)) && ((s = i.offsetLeft), (c = i.offsetTop));
    }
    return { width: a, height: o, x: s + Re(e), y: c };
}
function Be(e) {
    var t = V(e),
        n = Le(e),
        r = e.ownerDocument?.body,
        i = R(
            t.scrollWidth,
            t.clientWidth,
            r ? r.scrollWidth : 0,
            r ? r.clientWidth : 0,
        ),
        a = R(
            t.scrollHeight,
            t.clientHeight,
            r ? r.scrollHeight : 0,
            r ? r.clientHeight : 0,
        ),
        o = -n.scrollLeft + Re(e),
        s = -n.scrollTop;
    return (
        B(r || t).direction === `rtl` &&
            (o += R(t.clientWidth, r ? r.clientWidth : 0) - i),
        { width: i, height: a, x: o, y: s }
    );
}
function Ve(e) {
    var t = B(e),
        n = t.overflow,
        r = t.overflowX,
        i = t.overflowY;
    return /auto|scroll|overlay|hidden/.test(n + i + r);
}
function He(e) {
    return [`html`, `body`, `#document`].indexOf(M(e)) >= 0
        ? e.ownerDocument.body
        : F(e) && Ve(e)
          ? e
          : He(ue(e));
}
function Ue(e, t) {
    t === void 0 && (t = []);
    var n = He(e),
        r = n === e.ownerDocument?.body,
        i = N(n),
        a = r ? [i].concat(i.visualViewport || [], Ve(n) ? n : []) : n,
        o = t.concat(a);
    return r ? o : o.concat(Ue(ue(a)));
}
function We(e) {
    return Object.assign({}, e, {
        left: e.x,
        top: e.y,
        right: e.x + e.width,
        bottom: e.y + e.height,
    });
}
function Ge(e, t) {
    var n = z(e, !1, t === `fixed`);
    return (
        (n.top += e.clientTop),
        (n.left += e.clientLeft),
        (n.bottom = n.top + e.clientHeight),
        (n.right = n.left + e.clientWidth),
        (n.width = e.clientWidth),
        (n.height = e.clientHeight),
        (n.x = n.left),
        (n.y = n.top),
        n
    );
}
function Ke(e, t, n) {
    return t === `viewport` ? We(ze(e, n)) : P(t) ? Ge(t, n) : We(Be(V(e)));
}
function qe(e) {
    var t = Ue(ue(e)),
        n =
            [`absolute`, `fixed`].indexOf(B(e).position) >= 0 && F(e)
                ? pe(e)
                : e;
    return P(n)
        ? t.filter(function (e) {
              return P(e) && ce(e, n) && M(e) !== `body`;
          })
        : [];
}
function Je(e, t, n, r) {
    var i = t === `clippingParents` ? qe(e) : [].concat(t),
        a = [].concat(i, [n]),
        o = a[0],
        s = a.reduce(
            function (t, n) {
                var i = Ke(e, n, r);
                return (
                    (t.top = R(i.top, t.top)),
                    (t.right = re(i.right, t.right)),
                    (t.bottom = re(i.bottom, t.bottom)),
                    (t.left = R(i.left, t.left)),
                    t
                );
            },
            Ke(e, o, r),
        );
    return (
        (s.width = s.right - s.left),
        (s.height = s.bottom - s.top),
        (s.x = s.left),
        (s.y = s.top),
        s
    );
}
function Ye(e) {
    var t = e.reference,
        n = e.element,
        r = e.placement,
        i = r ? L(r) : null,
        a = r ? we(r) : null,
        o = t.x + t.width / 2 - n.width / 2,
        s = t.y + t.height / 2 - n.height / 2,
        c;
    switch (i) {
        case `top`:
            c = { x: o, y: t.y - n.height };
            break;
        case u:
            c = { x: o, y: t.y + t.height };
            break;
        case d:
            c = { x: t.x + t.width, y: s };
            break;
        case f:
            c = { x: t.x - n.width, y: s };
            break;
        default:
            c = { x: t.x, y: t.y };
    }
    var l = i ? me(i) : null;
    if (l != null) {
        var p = l === `y` ? `height` : `width`;
        switch (a) {
            case h:
                c[l] = c[l] - (t[p] / 2 - n[p] / 2);
                break;
            case `end`:
                c[l] = c[l] + (t[p] / 2 - n[p] / 2);
        }
    }
    return c;
}
function Xe(e, t) {
    t === void 0 && (t = {});
    var n = t,
        r = n.placement,
        i = r === void 0 ? e.placement : r,
        a = n.strategy,
        o = a === void 0 ? e.strategy : a,
        s = n.boundary,
        c = s === void 0 ? g : s,
        l = n.rootBoundary,
        u = l === void 0 ? _ : l,
        d = n.elementContext,
        f = d === void 0 ? v : d,
        p = n.altBoundary,
        h = p !== void 0 && p,
        b = n.padding,
        x = b === void 0 ? 0 : b,
        S = ve(typeof x == `number` ? ye(x, m) : x),
        C = f === `popper` ? y : v,
        w = e.rects.popper,
        T = e.elements[h ? C : f],
        E = Je(P(T) ? T : T.contextElement || V(e.elements.popper), c, u, o),
        D = z(e.elements.reference),
        O = Ye({
            reference: D,
            element: w,
            strategy: `absolute`,
            placement: i,
        }),
        k = We(Object.assign({}, w, O)),
        A = f === `popper` ? k : D,
        j = {
            top: E.top - A.top + S.top,
            bottom: A.bottom - E.bottom + S.bottom,
            left: E.left - A.left + S.left,
            right: A.right - E.right + S.right,
        },
        M = e.modifiersData.offset;
    if (f === `popper` && M) {
        var N = M[i];
        Object.keys(j).forEach(function (e) {
            var t = [`right`, `bottom`].indexOf(e) >= 0 ? 1 : -1,
                n = [`top`, `bottom`].indexOf(e) >= 0 ? `y` : `x`;
            j[e] += N[n] * t;
        });
    }
    return j;
}
function Ze(e, t) {
    t === void 0 && (t = {});
    var n = t,
        r = n.placement,
        i = n.boundary,
        a = n.rootBoundary,
        o = n.padding,
        s = n.flipVariations,
        c = n.allowedAutoPlacements,
        l = c === void 0 ? x : c,
        u = we(r),
        d = u
            ? s
                ? b
                : b.filter(function (e) {
                      return we(e) === u;
                  })
            : m,
        f = d.filter(function (e) {
            return l.indexOf(e) >= 0;
        });
    f.length === 0 && (f = d);
    var p = f.reduce(function (t, n) {
        return (
            (t[n] = Xe(e, {
                placement: n,
                boundary: i,
                rootBoundary: a,
                padding: o,
            })[L(n)]),
            t
        );
    }, {});
    return Object.keys(p).sort(function (e, t) {
        return p[e] - p[t];
    });
}
function Qe(e) {
    if (L(e) === `auto`) return [];
    var t = Pe(e);
    return [Ie(e), t, Ie(t)];
}
function $e(e) {
    var t = e.state,
        n = e.options,
        r = e.name;
    if (!t.modifiersData[r]._skip) {
        for (
            var i = n.mainAxis,
                a = i === void 0 || i,
                o = n.altAxis,
                s = o === void 0 || o,
                c = n.fallbackPlacements,
                l = n.padding,
                p = n.boundary,
                m = n.rootBoundary,
                g = n.altBoundary,
                _ = n.flipVariations,
                v = _ === void 0 || _,
                y = n.allowedAutoPlacements,
                b = t.options.placement,
                x = L(b) === b,
                S = c || (x || !v ? [Pe(b)] : Qe(b)),
                C = [b].concat(S).reduce(function (e, n) {
                    return e.concat(
                        L(n) === `auto`
                            ? Ze(t, {
                                  placement: n,
                                  boundary: p,
                                  rootBoundary: m,
                                  padding: l,
                                  flipVariations: v,
                                  allowedAutoPlacements: y,
                              })
                            : n,
                    );
                }, []),
                w = t.rects.reference,
                T = t.rects.popper,
                E = new Map(),
                D = !0,
                O = C[0],
                k = 0;
            k < C.length;
            k++
        ) {
            var A = C[k],
                j = L(A),
                M = we(A) === h,
                N = [`top`, u].indexOf(j) >= 0,
                P = N ? `width` : `height`,
                F = Xe(t, {
                    placement: A,
                    boundary: p,
                    rootBoundary: m,
                    altBoundary: g,
                    padding: l,
                }),
                I = N ? (M ? d : f) : M ? u : `top`;
            w[P] > T[P] && (I = Pe(I));
            var ee = Pe(I),
                te = [];
            if (
                (a && te.push(F[j] <= 0),
                s && te.push(F[I] <= 0, F[ee] <= 0),
                te.every(function (e) {
                    return e;
                }))
            ) {
                ((O = A), (D = !1));
                break;
            }
            E.set(A, te);
        }
        if (D)
            for (
                var ne = v ? 3 : 1,
                    R = function (e) {
                        var t = C.find(function (t) {
                            var n = E.get(t);
                            if (n)
                                return n.slice(0, e).every(function (e) {
                                    return e;
                                });
                        });
                        if (t) return ((O = t), `break`);
                    },
                    re = ne;
                re > 0 && R(re) !== `break`;
                re--
            );
        t.placement !== O &&
            ((t.modifiersData[r]._skip = !0),
            (t.placement = O),
            (t.reset = !0));
    }
}
var et = {
    name: `flip`,
    enabled: !0,
    phase: `main`,
    fn: $e,
    requiresIfExists: [`offset`],
    data: { _skip: !1 },
};
function tt(e, t, n) {
    return (
        n === void 0 && (n = { x: 0, y: 0 }),
        {
            top: e.top - t.height - n.y,
            right: e.right - t.width + n.x,
            bottom: e.bottom - t.height + n.y,
            left: e.left - t.width - n.x,
        }
    );
}
function nt(e) {
    return [`top`, d, u, f].some(function (t) {
        return e[t] >= 0;
    });
}
function rt(e) {
    var t = e.state,
        n = e.name,
        r = t.rects.reference,
        i = t.rects.popper,
        a = t.modifiersData.preventOverflow,
        o = Xe(t, { elementContext: `reference` }),
        s = Xe(t, { altBoundary: !0 }),
        c = tt(o, r),
        l = tt(s, i, a),
        u = nt(c),
        d = nt(l);
    ((t.modifiersData[n] = {
        referenceClippingOffsets: c,
        popperEscapeOffsets: l,
        isReferenceHidden: u,
        hasPopperEscaped: d,
    }),
        (t.attributes.popper = Object.assign({}, t.attributes.popper, {
            "data-popper-reference-hidden": u,
            "data-popper-escaped": d,
        })));
}
var it = {
    name: `hide`,
    enabled: !0,
    phase: `main`,
    requiresIfExists: [`preventOverflow`],
    fn: rt,
};
function at(e, t, n) {
    var r = L(e),
        i = [`left`, `top`].indexOf(r) >= 0 ? -1 : 1,
        a =
            typeof n == `function`
                ? n(Object.assign({}, t, { placement: e }))
                : n,
        o = a[0],
        s = a[1];
    return (
        (o ||= 0),
        (s = (s || 0) * i),
        [`left`, `right`].indexOf(r) >= 0 ? { x: s, y: o } : { x: o, y: s }
    );
}
function ot(e) {
    var t = e.state,
        n = e.options,
        r = e.name,
        i = n.offset,
        a = i === void 0 ? [0, 0] : i,
        o = x.reduce(function (e, n) {
            return ((e[n] = at(n, t.rects, a)), e);
        }, {}),
        s = o[t.placement],
        c = s.x,
        l = s.y;
    (t.modifiersData.popperOffsets != null &&
        ((t.modifiersData.popperOffsets.x += c),
        (t.modifiersData.popperOffsets.y += l)),
        (t.modifiersData[r] = o));
}
var st = {
    name: `offset`,
    enabled: !0,
    phase: `main`,
    requires: [`popperOffsets`],
    fn: ot,
};
function ct(e) {
    var t = e.state,
        n = e.name;
    t.modifiersData[n] = Ye({
        reference: t.rects.reference,
        element: t.rects.popper,
        strategy: `absolute`,
        placement: t.placement,
    });
}
var lt = {
    name: `popperOffsets`,
    enabled: !0,
    phase: `read`,
    fn: ct,
    data: {},
};
function ut(e) {
    return e === `x` ? `y` : `x`;
}
function dt(e) {
    var t = e.state,
        n = e.options,
        r = e.name,
        i = n.mainAxis,
        a = i === void 0 || i,
        o = n.altAxis,
        s = o !== void 0 && o,
        c = n.boundary,
        l = n.rootBoundary,
        p = n.altBoundary,
        m = n.padding,
        h = n.tether,
        g = h === void 0 || h,
        _ = n.tetherOffset,
        v = _ === void 0 ? 0 : _,
        y = Xe(t, { boundary: c, rootBoundary: l, padding: m, altBoundary: p }),
        b = L(t.placement),
        x = we(t.placement),
        S = !x,
        C = me(b),
        w = ut(C),
        T = t.modifiersData.popperOffsets,
        E = t.rects.reference,
        D = t.rects.popper,
        O =
            typeof v == `function`
                ? v(Object.assign({}, t.rects, { placement: t.placement }))
                : v,
        k =
            typeof O == `number`
                ? { mainAxis: O, altAxis: O }
                : Object.assign({ mainAxis: 0, altAxis: 0 }, O),
        A = t.modifiersData.offset ? t.modifiersData.offset[t.placement] : null,
        j = { x: 0, y: 0 };
    if (T) {
        if (a) {
            var M = C === `y` ? `top` : f,
                N = C === `y` ? u : d,
                P = C === `y` ? `height` : `width`,
                F = T[C],
                I = F + y[M],
                ee = F - y[N],
                te = g ? -D[P] / 2 : 0,
                ne = x === `start` ? E[P] : D[P],
                ie = x === `start` ? -D[P] : -E[P],
                ae = t.elements.arrow,
                oe = g && ae ? se(ae) : { width: 0, height: 0 },
                z = t.modifiersData[`arrow#persistent`]
                    ? t.modifiersData[`arrow#persistent`].padding
                    : _e(),
                ce = z[M],
                B = z[N],
                le = he(0, E[P], oe[P]),
                V = S
                    ? E[P] / 2 - te - le - ce - k.mainAxis
                    : ne - le - ce - k.mainAxis,
                ue = S
                    ? -E[P] / 2 + te + le + B + k.mainAxis
                    : ie + le + B + k.mainAxis,
                de = t.elements.arrow && pe(t.elements.arrow),
                fe = de
                    ? C === `y`
                        ? de.clientTop || 0
                        : de.clientLeft || 0
                    : 0,
                ve = A?.[C] ?? 0,
                ye = F + V - ve - fe,
                be = F + ue - ve,
                xe = he(g ? re(I, ye) : I, F, g ? R(ee, be) : ee);
            ((T[C] = xe), (j[C] = xe - F));
        }
        if (s) {
            var Se = C === `x` ? `top` : f,
                Ce = C === `x` ? u : d,
                Te = T[w],
                Ee = w === `y` ? `height` : `width`,
                De = Te + y[Se],
                Oe = Te - y[Ce],
                ke = [`top`, f].indexOf(b) !== -1,
                Ae = A?.[w] ?? 0,
                je = ke ? De : Te - E[Ee] - D[Ee] - Ae + k.altAxis,
                Me = ke ? Te + E[Ee] + D[Ee] - Ae - k.altAxis : Oe,
                Ne =
                    g && ke ? ge(je, Te, Me) : he(g ? je : De, Te, g ? Me : Oe);
            ((T[w] = Ne), (j[w] = Ne - Te));
        }
        t.modifiersData[r] = j;
    }
}
var ft = {
    name: `preventOverflow`,
    enabled: !0,
    phase: `main`,
    fn: dt,
    requiresIfExists: [`offset`],
};
function pt(e) {
    return { scrollLeft: e.scrollLeft, scrollTop: e.scrollTop };
}
function mt(e) {
    return e === N(e) || !F(e) ? Le(e) : pt(e);
}
function ht(e) {
    var t = e.getBoundingClientRect(),
        n = ie(t.width) / e.offsetWidth || 1,
        r = ie(t.height) / e.offsetHeight || 1;
    return n !== 1 || r !== 1;
}
function gt(e, t, n) {
    n === void 0 && (n = !1);
    var r = F(t),
        i = F(t) && ht(t),
        a = V(t),
        o = z(e, i, n),
        s = { scrollLeft: 0, scrollTop: 0 },
        c = { x: 0, y: 0 };
    return (
        (r || (!r && !n)) &&
            ((M(t) !== `body` || Ve(a)) && (s = mt(t)),
            F(t)
                ? ((c = z(t, !0)), (c.x += t.clientLeft), (c.y += t.clientTop))
                : a && (c.x = Re(a))),
        {
            x: o.left + s.scrollLeft - c.x,
            y: o.top + s.scrollTop - c.y,
            width: o.width,
            height: o.height,
        }
    );
}
function _t(e) {
    var t = new Map(),
        n = new Set(),
        r = [];
    e.forEach(function (e) {
        t.set(e.name, e);
    });
    function i(e) {
        (n.add(e.name),
            []
                .concat(e.requires || [], e.requiresIfExists || [])
                .forEach(function (e) {
                    if (!n.has(e)) {
                        var r = t.get(e);
                        r && i(r);
                    }
                }),
            r.push(e));
    }
    return (
        e.forEach(function (e) {
            n.has(e.name) || i(e);
        }),
        r
    );
}
function vt(e) {
    var t = _t(e);
    return j.reduce(function (e, n) {
        return e.concat(
            t.filter(function (e) {
                return e.phase === n;
            }),
        );
    }, []);
}
function yt(e) {
    var t;
    return function () {
        return (
            (t ||= new Promise(function (n) {
                Promise.resolve().then(function () {
                    ((t = void 0), n(e()));
                });
            })),
            t
        );
    };
}
function bt(e) {
    var t = e.reduce(function (e, t) {
        var n = e[t.name];
        return (
            (e[t.name] = n
                ? Object.assign({}, n, t, {
                      options: Object.assign({}, n.options, t.options),
                      data: Object.assign({}, n.data, t.data),
                  })
                : t),
            e
        );
    }, {});
    return Object.keys(t).map(function (e) {
        return t[e];
    });
}
var xt = { placement: `bottom`, modifiers: [], strategy: `absolute` };
function St() {
    return ![...arguments].some(function (e) {
        return !(e && typeof e.getBoundingClientRect == `function`);
    });
}
function Ct(e) {
    e === void 0 && (e = {});
    var t = e,
        n = t.defaultModifiers,
        r = n === void 0 ? [] : n,
        i = t.defaultOptions,
        a = i === void 0 ? xt : i;
    return function (e, t, n) {
        n === void 0 && (n = a);
        var i = {
                placement: `bottom`,
                orderedModifiers: [],
                options: Object.assign({}, xt, a),
                modifiersData: {},
                elements: { reference: e, popper: t },
                attributes: {},
                styles: {},
            },
            o = [],
            s = !1,
            c = {
                state: i,
                setOptions: function (n) {
                    var o = typeof n == `function` ? n(i.options) : n;
                    (u(),
                        (i.options = Object.assign({}, a, i.options, o)),
                        (i.scrollParents = {
                            reference: P(e)
                                ? Ue(e)
                                : e.contextElement
                                  ? Ue(e.contextElement)
                                  : [],
                            popper: Ue(t),
                        }));
                    var s = vt(bt([].concat(r, i.options.modifiers)));
                    return (
                        (i.orderedModifiers = s.filter(function (e) {
                            return e.enabled;
                        })),
                        l(),
                        c.update()
                    );
                },
                forceUpdate: function () {
                    if (!s) {
                        var e = i.elements,
                            t = e.reference,
                            n = e.popper;
                        if (St(t, n)) {
                            ((i.rects = {
                                reference: gt(
                                    t,
                                    pe(n),
                                    i.options.strategy === `fixed`,
                                ),
                                popper: se(n),
                            }),
                                (i.reset = !1),
                                (i.placement = i.options.placement),
                                i.orderedModifiers.forEach(function (e) {
                                    return (i.modifiersData[e.name] =
                                        Object.assign({}, e.data));
                                }));
                            for (var r = 0; r < i.orderedModifiers.length; r++)
                                if (i.reset === !0) ((i.reset = !1), (r = -1));
                                else {
                                    var a = i.orderedModifiers[r],
                                        o = a.fn,
                                        l = a.options,
                                        u = l === void 0 ? {} : l,
                                        d = a.name;
                                    typeof o == `function` &&
                                        (i =
                                            o({
                                                state: i,
                                                options: u,
                                                name: d,
                                                instance: c,
                                            }) || i);
                                }
                        }
                    }
                },
                update: yt(function () {
                    return new Promise(function (e) {
                        (c.forceUpdate(), e(i));
                    });
                }),
                destroy: function () {
                    (u(), (s = !0));
                },
            };
        if (!St(e, t)) return c;
        c.setOptions(n).then(function (e) {
            !s && n.onFirstUpdate && n.onFirstUpdate(e);
        });
        function l() {
            i.orderedModifiers.forEach(function (e) {
                var t = e.name,
                    n = e.options,
                    r = n === void 0 ? {} : n,
                    a = e.effect;
                if (typeof a == `function`) {
                    var s = a({ state: i, name: t, instance: c, options: r });
                    o.push(s || function () {});
                }
            });
        }
        function u() {
            (o.forEach(function (e) {
                return e();
            }),
                (o = []));
        }
        return c;
    };
}
var wt = Ct(),
    Tt = Ct({ defaultModifiers: [Me, lt, ke, ne] }),
    Et = Ct({ defaultModifiers: [Me, lt, ke, ne, st, et, ft, Ce, it] }),
    Dt = s({
        afterMain: () => D,
        afterRead: () => w,
        afterWrite: () => A,
        applyStyles: () => ne,
        arrow: () => Ce,
        auto: () => p,
        basePlacements: () => m,
        beforeMain: () => T,
        beforeRead: () => S,
        beforeWrite: () => O,
        bottom: () => u,
        clippingParents: () => g,
        computeStyles: () => ke,
        createPopper: () => Et,
        createPopperBase: () => wt,
        createPopperLite: () => Tt,
        detectOverflow: () => Xe,
        end: () => `end`,
        eventListeners: () => Me,
        flip: () => et,
        hide: () => it,
        left: () => f,
        main: () => E,
        modifierPhases: () => j,
        offset: () => st,
        placements: () => x,
        popper: () => v,
        popperGenerator: () => Ct,
        popperOffsets: () => lt,
        preventOverflow: () => ft,
        read: () => C,
        reference: () => y,
        right: () => d,
        start: () => h,
        top: () => `top`,
        variationPlacements: () => b,
        viewport: () => _,
        write: () => k,
    }),
    Ot = s({
        Alert: () => En,
        Button: () => Nn,
        Carousel: () => kr,
        Collapse: () => Xr,
        Dropdown: () => Pi,
        Modal: () => Ea,
        Offcanvas: () => qa,
        Popover: () => Io,
        ScrollSpy: () => es,
        Tab: () => ks,
        Toast: () => Ks,
        Tooltip: () => Ao,
    }),
    kt = new Map(),
    At = {
        set(e, t, n) {
            kt.has(e) || kt.set(e, new Map());
            let r = kt.get(e);
            !r.has(t) && r.size !== 0
                ? console.error(
                      `Bootstrap doesn't allow more than one instance per element. Bound instance: ${Array.from(r.keys())[0]}.`,
                  )
                : r.set(t, n);
        },
        get(e, t) {
            return (kt.has(e) && kt.get(e).get(t)) || null;
        },
        remove(e, t) {
            if (!kt.has(e)) return;
            let n = kt.get(e);
            (n.delete(t), n.size === 0 && kt.delete(e));
        },
    },
    jt = 1e6,
    Mt = 1e3,
    Nt = `transitionend`,
    Pt = (e) => (
        e &&
            window.CSS &&
            window.CSS.escape &&
            (e = e.replace(/#([^\s"#']+)/g, (e, t) => `#${CSS.escape(t)}`)),
        e
    ),
    Ft = (e) =>
        e == null
            ? `${e}`
            : Object.prototype.toString
                  .call(e)
                  .match(/\s([a-z]+)/i)[1]
                  .toLowerCase(),
    It = (e) => {
        do e += Math.floor(Math.random() * jt);
        while (document.getElementById(e));
        return e;
    },
    Lt = (e) => {
        if (!e) return 0;
        let { transitionDuration: t, transitionDelay: n } =
            window.getComputedStyle(e);
        return !Number.parseFloat(t) && !Number.parseFloat(n)
            ? 0
            : ((t = t.split(`,`)[0]),
              (n = n.split(`,`)[0]),
              (Number.parseFloat(t) + Number.parseFloat(n)) * Mt);
    },
    Rt = (e) => {
        e.dispatchEvent(new Event(Nt));
    },
    H = (e) =>
        !e || typeof e != `object`
            ? !1
            : (e.jquery !== void 0 && (e = e[0]), e.nodeType !== void 0),
    zt = (e) =>
        H(e)
            ? e.jquery
                ? e[0]
                : e
            : typeof e == `string` && e.length > 0
              ? document.querySelector(Pt(e))
              : null,
    Bt = (e) => {
        if (!H(e) || e.getClientRects().length === 0) return !1;
        let t =
                getComputedStyle(e).getPropertyValue(`visibility`) ===
                `visible`,
            n = e.closest(`details:not([open])`);
        if (!n) return t;
        if (n !== e) {
            let t = e.closest(`summary`);
            if ((t && t.parentNode !== n) || t === null) return !1;
        }
        return t;
    },
    U = (e) =>
        !e ||
        e.nodeType !== Node.ELEMENT_NODE ||
        e.classList.contains(`disabled`)
            ? !0
            : e.disabled === void 0
              ? e.hasAttribute(`disabled`) &&
                e.getAttribute(`disabled`) !== `false`
              : e.disabled,
    Vt = (e) => {
        if (!document.documentElement.attachShadow) return null;
        if (typeof e.getRootNode == `function`) {
            let t = e.getRootNode();
            return t instanceof ShadowRoot ? t : null;
        }
        return e instanceof ShadowRoot
            ? e
            : e.parentNode
              ? Vt(e.parentNode)
              : null;
    },
    Ht = () => {},
    Ut = (e) => {
        e.offsetHeight;
    },
    Wt = () =>
        window.jQuery && !document.body.hasAttribute(`data-bs-no-jquery`)
            ? window.jQuery
            : null,
    Gt = [],
    Kt = (e) => {
        document.readyState === `loading`
            ? (Gt.length ||
                  document.addEventListener(`DOMContentLoaded`, () => {
                      for (let e of Gt) e();
                  }),
              Gt.push(e))
            : e();
    },
    W = () => document.documentElement.dir === `rtl`,
    G = (e) => {
        Kt(() => {
            let t = Wt();
            if (t) {
                let n = e.NAME,
                    r = t.fn[n];
                ((t.fn[n] = e.jQueryInterface),
                    (t.fn[n].Constructor = e),
                    (t.fn[n].noConflict = () => (
                        (t.fn[n] = r),
                        e.jQueryInterface
                    )));
            }
        });
    },
    K = (e, t = [], n = e) => (typeof e == `function` ? e.call(...t) : n),
    qt = (e, t, n = !0) => {
        if (!n) {
            K(e);
            return;
        }
        let r = Lt(t) + 5,
            i = !1,
            a = ({ target: n }) => {
                n === t && ((i = !0), t.removeEventListener(Nt, a), K(e));
            };
        (t.addEventListener(Nt, a),
            setTimeout(() => {
                i || Rt(t);
            }, r));
    },
    Jt = (e, t, n, r) => {
        let i = e.length,
            a = e.indexOf(t);
        return a === -1
            ? !n && r
                ? e[i - 1]
                : e[0]
            : ((a += n ? 1 : -1),
              r && (a = (a + i) % i),
              e[Math.max(0, Math.min(a, i - 1))]);
    },
    Yt = /[^.]*(?=\..*)\.|.*/,
    Xt = /\..*/,
    Zt = /::\d+$/,
    Qt = {},
    $t = 1,
    en = { mouseenter: `mouseover`, mouseleave: `mouseout` },
    tn = new Set(
        `click.dblclick.mouseup.mousedown.contextmenu.mousewheel.DOMMouseScroll.mouseover.mouseout.mousemove.selectstart.selectend.keydown.keypress.keyup.orientationchange.touchstart.touchmove.touchend.touchcancel.pointerdown.pointermove.pointerup.pointerleave.pointercancel.gesturestart.gesturechange.gestureend.focus.blur.change.reset.select.submit.focusin.focusout.load.unload.beforeunload.resize.move.DOMContentLoaded.readystatechange.error.abort.scroll`.split(
            `.`,
        ),
    );
function nn(e, t) {
    return (t && `${t}::${$t++}`) || e.uidEvent || $t++;
}
function rn(e) {
    let t = nn(e);
    return ((e.uidEvent = t), (Qt[t] = Qt[t] || {}), Qt[t]);
}
function an(e, t) {
    return function n(r) {
        return (
            pn(r, { delegateTarget: e }),
            n.oneOff && q.off(e, r.type, t),
            t.apply(e, [r])
        );
    };
}
function on(e, t, n) {
    return function r(i) {
        let a = e.querySelectorAll(t);
        for (let { target: o } = i; o && o !== this; o = o.parentNode)
            for (let s of a)
                if (s === o)
                    return (
                        pn(i, { delegateTarget: o }),
                        r.oneOff && q.off(e, i.type, t, n),
                        n.apply(o, [i])
                    );
    };
}
function sn(e, t, n = null) {
    return Object.values(e).find(
        (e) => e.callable === t && e.delegationSelector === n,
    );
}
function cn(e, t, n) {
    let r = typeof t == `string`,
        i = r ? n : t || n,
        a = fn(e);
    return (tn.has(a) || (a = e), [r, i, a]);
}
function ln(e, t, n, r, i) {
    if (typeof t != `string` || !e) return;
    let [a, o, s] = cn(t, n, r);
    t in en &&
        (o = ((e) =>
            function (t) {
                if (
                    !t.relatedTarget ||
                    (t.relatedTarget !== t.delegateTarget &&
                        !t.delegateTarget.contains(t.relatedTarget))
                )
                    return e.call(this, t);
            })(o));
    let c = rn(e),
        l = c[s] || (c[s] = {}),
        u = sn(l, o, a ? n : null);
    if (u) {
        u.oneOff = u.oneOff && i;
        return;
    }
    let d = nn(o, t.replace(Yt, ``)),
        f = a ? on(e, n, o) : an(e, o);
    ((f.delegationSelector = a ? n : null),
        (f.callable = o),
        (f.oneOff = i),
        (f.uidEvent = d),
        (l[d] = f),
        e.addEventListener(s, f, a));
}
function un(e, t, n, r, i) {
    let a = sn(t[n], r, i);
    a && (e.removeEventListener(n, a, !!i), delete t[n][a.uidEvent]);
}
function dn(e, t, n, r) {
    let i = t[n] || {};
    for (let [a, o] of Object.entries(i))
        a.includes(r) && un(e, t, n, o.callable, o.delegationSelector);
}
function fn(e) {
    return ((e = e.replace(Xt, ``)), en[e] || e);
}
var q = {
    on(e, t, n, r) {
        ln(e, t, n, r, !1);
    },
    one(e, t, n, r) {
        ln(e, t, n, r, !0);
    },
    off(e, t, n, r) {
        if (typeof t != `string` || !e) return;
        let [i, a, o] = cn(t, n, r),
            s = o !== t,
            c = rn(e),
            l = c[o] || {},
            u = t.startsWith(`.`);
        if (a !== void 0) {
            if (!Object.keys(l).length) return;
            un(e, c, o, a, i ? n : null);
        } else {
            if (u) for (let n of Object.keys(c)) dn(e, c, n, t.slice(1));
            for (let [n, r] of Object.entries(l)) {
                let i = n.replace(Zt, ``);
                (!s || t.includes(i)) &&
                    un(e, c, o, r.callable, r.delegationSelector);
            }
        }
    },
    trigger(e, t, n) {
        if (typeof t != `string` || !e) return null;
        let r = Wt(),
            i = t !== fn(t),
            a = null,
            o = !0,
            s = !0,
            c = !1;
        i &&
            r &&
            ((a = r.Event(t, n)),
            r(e).trigger(a),
            (o = !a.isPropagationStopped()),
            (s = !a.isImmediatePropagationStopped()),
            (c = a.isDefaultPrevented()));
        let l = pn(new Event(t, { bubbles: o, cancelable: !0 }), n);
        return (
            c && l.preventDefault(),
            s && e.dispatchEvent(l),
            l.defaultPrevented && a && a.preventDefault(),
            l
        );
    },
};
function pn(e, t = {}) {
    for (let [n, r] of Object.entries(t))
        try {
            e[n] = r;
        } catch {
            Object.defineProperty(e, n, {
                configurable: !0,
                get() {
                    return r;
                },
            });
        }
    return e;
}
function mn(e) {
    if (e === `true`) return !0;
    if (e === `false`) return !1;
    if (e === Number(e).toString()) return Number(e);
    if (e === `` || e === `null`) return null;
    if (typeof e != `string`) return e;
    try {
        return JSON.parse(decodeURIComponent(e));
    } catch {
        return e;
    }
}
function hn(e) {
    return e.replace(/[A-Z]/g, (e) => `-${e.toLowerCase()}`);
}
var J = {
        setDataAttribute(e, t, n) {
            e.setAttribute(`data-bs-${hn(t)}`, n);
        },
        removeDataAttribute(e, t) {
            e.removeAttribute(`data-bs-${hn(t)}`);
        },
        getDataAttributes(e) {
            if (!e) return {};
            let t = {},
                n = Object.keys(e.dataset).filter(
                    (e) => e.startsWith(`bs`) && !e.startsWith(`bsConfig`),
                );
            for (let r of n) {
                let n = r.replace(/^bs/, ``);
                ((n = n.charAt(0).toLowerCase() + n.slice(1)),
                    (t[n] = mn(e.dataset[r])));
            }
            return t;
        },
        getDataAttribute(e, t) {
            return mn(e.getAttribute(`data-bs-${hn(t)}`));
        },
    },
    gn = class {
        static get Default() {
            return {};
        }
        static get DefaultType() {
            return {};
        }
        static get NAME() {
            throw Error(
                `You have to implement the static method "NAME", for each component!`,
            );
        }
        _getConfig(e) {
            return (
                (e = this._mergeConfigObj(e)),
                (e = this._configAfterMerge(e)),
                this._typeCheckConfig(e),
                e
            );
        }
        _configAfterMerge(e) {
            return e;
        }
        _mergeConfigObj(e, t) {
            let n = H(t) ? J.getDataAttribute(t, `config`) : {};
            return {
                ...this.constructor.Default,
                ...(typeof n == `object` ? n : {}),
                ...(H(t) ? J.getDataAttributes(t) : {}),
                ...(typeof e == `object` ? e : {}),
            };
        }
        _typeCheckConfig(e, t = this.constructor.DefaultType) {
            for (let [n, r] of Object.entries(t)) {
                let t = e[n],
                    i = H(t) ? `element` : Ft(t);
                if (!new RegExp(r).test(i))
                    throw TypeError(
                        `${this.constructor.NAME.toUpperCase()}: Option "${n}" provided type "${i}" but expected type "${r}".`,
                    );
            }
        }
    },
    _n = `5.3.8`,
    Y = class extends gn {
        constructor(e, t) {
            (super(),
                (e = zt(e)),
                e &&
                    ((this._element = e),
                    (this._config = this._getConfig(t)),
                    At.set(this._element, this.constructor.DATA_KEY, this)));
        }
        dispose() {
            (At.remove(this._element, this.constructor.DATA_KEY),
                q.off(this._element, this.constructor.EVENT_KEY));
            for (let e of Object.getOwnPropertyNames(this)) this[e] = null;
        }
        _queueCallback(e, t, n = !0) {
            qt(e, t, n);
        }
        _getConfig(e) {
            return (
                (e = this._mergeConfigObj(e, this._element)),
                (e = this._configAfterMerge(e)),
                this._typeCheckConfig(e),
                e
            );
        }
        static getInstance(e) {
            return At.get(zt(e), this.DATA_KEY);
        }
        static getOrCreateInstance(e, t = {}) {
            return (
                this.getInstance(e) ||
                new this(e, typeof t == `object` ? t : null)
            );
        }
        static get VERSION() {
            return _n;
        }
        static get DATA_KEY() {
            return `bs.${this.NAME}`;
        }
        static get EVENT_KEY() {
            return `.${this.DATA_KEY}`;
        }
        static eventName(e) {
            return `${e}${this.EVENT_KEY}`;
        }
    },
    vn = (e) => {
        let t = e.getAttribute(`data-bs-target`);
        if (!t || t === `#`) {
            let n = e.getAttribute(`href`);
            if (!n || (!n.includes(`#`) && !n.startsWith(`.`))) return null;
            (n.includes(`#`) &&
                !n.startsWith(`#`) &&
                (n = `#${n.split(`#`)[1]}`),
                (t = n && n !== `#` ? n.trim() : null));
        }
        return t
            ? t
                  .split(`,`)
                  .map((e) => Pt(e))
                  .join(`,`)
            : null;
    },
    X = {
        find(e, t = document.documentElement) {
            return [].concat(...Element.prototype.querySelectorAll.call(t, e));
        },
        findOne(e, t = document.documentElement) {
            return Element.prototype.querySelector.call(t, e);
        },
        children(e, t) {
            return [].concat(...e.children).filter((e) => e.matches(t));
        },
        parents(e, t) {
            let n = [],
                r = e.parentNode.closest(t);
            for (; r; ) (n.push(r), (r = r.parentNode.closest(t)));
            return n;
        },
        prev(e, t) {
            let n = e.previousElementSibling;
            for (; n; ) {
                if (n.matches(t)) return [n];
                n = n.previousElementSibling;
            }
            return [];
        },
        next(e, t) {
            let n = e.nextElementSibling;
            for (; n; ) {
                if (n.matches(t)) return [n];
                n = n.nextElementSibling;
            }
            return [];
        },
        focusableChildren(e) {
            let t = [
                `a`,
                `button`,
                `input`,
                `textarea`,
                `select`,
                `details`,
                `[tabindex]`,
                `[contenteditable="true"]`,
            ]
                .map((e) => `${e}:not([tabindex^="-"])`)
                .join(`,`);
            return this.find(t, e).filter((e) => !U(e) && Bt(e));
        },
        getSelectorFromElement(e) {
            let t = vn(e);
            return t && X.findOne(t) ? t : null;
        },
        getElementFromSelector(e) {
            let t = vn(e);
            return t ? X.findOne(t) : null;
        },
        getMultipleElementsFromSelector(e) {
            let t = vn(e);
            return t ? X.find(t) : [];
        },
    },
    yn = (e, t = `hide`) => {
        let n = `click.dismiss${e.EVENT_KEY}`,
            r = e.NAME;
        q.on(document, n, `[data-bs-dismiss="${r}"]`, function (n) {
            if (
                ([`A`, `AREA`].includes(this.tagName) && n.preventDefault(),
                U(this))
            )
                return;
            let i = X.getElementFromSelector(this) || this.closest(`.${r}`);
            e.getOrCreateInstance(i)[t]();
        });
    },
    bn = `alert`,
    xn = `.bs.alert`,
    Sn = `close${xn}`,
    Cn = `closed${xn}`,
    wn = `fade`,
    Tn = `show`,
    En = class e extends Y {
        static get NAME() {
            return bn;
        }
        close() {
            if (q.trigger(this._element, Sn).defaultPrevented) return;
            this._element.classList.remove(Tn);
            let e = this._element.classList.contains(wn);
            this._queueCallback(() => this._destroyElement(), this._element, e);
        }
        _destroyElement() {
            (this._element.remove(),
                q.trigger(this._element, Cn),
                this.dispose());
        }
        static jQueryInterface(t) {
            return this.each(function () {
                let n = e.getOrCreateInstance(this);
                if (typeof t == `string`) {
                    if (
                        n[t] === void 0 ||
                        t.startsWith(`_`) ||
                        t === `constructor`
                    )
                        throw TypeError(`No method named "${t}"`);
                    n[t](this);
                }
            });
        }
    };
(yn(En, `close`), G(En));
var Dn = `button`,
    On = `.bs.button`,
    kn = `.data-api`,
    An = `active`,
    jn = `[data-bs-toggle="button"]`,
    Mn = `click${On}${kn}`,
    Nn = class e extends Y {
        static get NAME() {
            return Dn;
        }
        toggle() {
            this._element.setAttribute(
                `aria-pressed`,
                this._element.classList.toggle(An),
            );
        }
        static jQueryInterface(t) {
            return this.each(function () {
                let n = e.getOrCreateInstance(this);
                t === `toggle` && n[t]();
            });
        }
    };
(q.on(document, Mn, jn, (e) => {
    e.preventDefault();
    let t = e.target.closest(jn);
    Nn.getOrCreateInstance(t).toggle();
}),
    G(Nn));
var Pn = `swipe`,
    Fn = `.bs.swipe`,
    In = `touchstart${Fn}`,
    Ln = `touchmove${Fn}`,
    Rn = `touchend${Fn}`,
    zn = `pointerdown${Fn}`,
    Bn = `pointerup${Fn}`,
    Vn = `touch`,
    Hn = `pen`,
    Un = `pointer-event`,
    Wn = 40,
    Gn = { endCallback: null, leftCallback: null, rightCallback: null },
    Kn = {
        endCallback: `(function|null)`,
        leftCallback: `(function|null)`,
        rightCallback: `(function|null)`,
    },
    qn = class e extends gn {
        constructor(t, n) {
            (super(),
                (this._element = t),
                t &&
                    e.isSupported() &&
                    ((this._config = this._getConfig(n)),
                    (this._deltaX = 0),
                    (this._supportPointerEvents = !!window.PointerEvent),
                    this._initEvents()));
        }
        static get Default() {
            return Gn;
        }
        static get DefaultType() {
            return Kn;
        }
        static get NAME() {
            return Pn;
        }
        dispose() {
            q.off(this._element, Fn);
        }
        _start(e) {
            this._supportPointerEvents
                ? this._eventIsPointerPenTouch(e) && (this._deltaX = e.clientX)
                : (this._deltaX = e.touches[0].clientX);
        }
        _end(e) {
            (this._eventIsPointerPenTouch(e) &&
                (this._deltaX = e.clientX - this._deltaX),
                this._handleSwipe(),
                K(this._config.endCallback));
        }
        _move(e) {
            this._deltaX =
                e.touches && e.touches.length > 1
                    ? 0
                    : e.touches[0].clientX - this._deltaX;
        }
        _handleSwipe() {
            let e = Math.abs(this._deltaX);
            if (e <= Wn) return;
            let t = e / this._deltaX;
            ((this._deltaX = 0),
                t &&
                    K(
                        t > 0
                            ? this._config.rightCallback
                            : this._config.leftCallback,
                    ));
        }
        _initEvents() {
            this._supportPointerEvents
                ? (q.on(this._element, zn, (e) => this._start(e)),
                  q.on(this._element, Bn, (e) => this._end(e)),
                  this._element.classList.add(Un))
                : (q.on(this._element, In, (e) => this._start(e)),
                  q.on(this._element, Ln, (e) => this._move(e)),
                  q.on(this._element, Rn, (e) => this._end(e)));
        }
        _eventIsPointerPenTouch(e) {
            return (
                this._supportPointerEvents &&
                (e.pointerType === Hn || e.pointerType === Vn)
            );
        }
        static isSupported() {
            return (
                `ontouchstart` in document.documentElement ||
                navigator.maxTouchPoints > 0
            );
        }
    },
    Jn = `carousel`,
    Yn = `.bs.carousel`,
    Xn = `.data-api`,
    Zn = `ArrowLeft`,
    Qn = `ArrowRight`,
    $n = 500,
    er = `next`,
    tr = `prev`,
    nr = `left`,
    rr = `right`,
    ir = `slide${Yn}`,
    ar = `slid${Yn}`,
    or = `keydown${Yn}`,
    sr = `mouseenter${Yn}`,
    cr = `mouseleave${Yn}`,
    lr = `dragstart${Yn}`,
    ur = `load${Yn}${Xn}`,
    dr = `click${Yn}${Xn}`,
    fr = `carousel`,
    pr = `active`,
    mr = `slide`,
    hr = `carousel-item-end`,
    gr = `carousel-item-start`,
    _r = `carousel-item-next`,
    vr = `carousel-item-prev`,
    yr = `.active`,
    br = `.carousel-item`,
    xr = `.active.carousel-item`,
    Sr = `.carousel-item img`,
    Cr = `.carousel-indicators`,
    wr = `[data-bs-slide], [data-bs-slide-to]`,
    Tr = `[data-bs-ride="carousel"]`,
    Er = { [Zn]: rr, [Qn]: nr },
    Dr = {
        interval: 5e3,
        keyboard: !0,
        pause: `hover`,
        ride: !1,
        touch: !0,
        wrap: !0,
    },
    Or = {
        interval: `(number|boolean)`,
        keyboard: `boolean`,
        pause: `(string|boolean)`,
        ride: `(boolean|string)`,
        touch: `boolean`,
        wrap: `boolean`,
    },
    kr = class e extends Y {
        constructor(e, t) {
            (super(e, t),
                (this._interval = null),
                (this._activeElement = null),
                (this._isSliding = !1),
                (this.touchTimeout = null),
                (this._swipeHelper = null),
                (this._indicatorsElement = X.findOne(Cr, this._element)),
                this._addEventListeners(),
                this._config.ride === fr && this.cycle());
        }
        static get Default() {
            return Dr;
        }
        static get DefaultType() {
            return Or;
        }
        static get NAME() {
            return Jn;
        }
        next() {
            this._slide(er);
        }
        nextWhenVisible() {
            !document.hidden && Bt(this._element) && this.next();
        }
        prev() {
            this._slide(tr);
        }
        pause() {
            (this._isSliding && Rt(this._element), this._clearInterval());
        }
        cycle() {
            (this._clearInterval(),
                this._updateInterval(),
                (this._interval = setInterval(
                    () => this.nextWhenVisible(),
                    this._config.interval,
                )));
        }
        _maybeEnableCycle() {
            this._config.ride &&
                (this._isSliding
                    ? q.one(this._element, ar, () => this.cycle())
                    : this.cycle());
        }
        to(e) {
            let t = this._getItems();
            if (e > t.length - 1 || e < 0) return;
            if (this._isSliding) {
                q.one(this._element, ar, () => this.to(e));
                return;
            }
            let n = this._getItemIndex(this._getActive());
            if (n === e) return;
            let r = e > n ? er : tr;
            this._slide(r, t[e]);
        }
        dispose() {
            (this._swipeHelper && this._swipeHelper.dispose(), super.dispose());
        }
        _configAfterMerge(e) {
            return ((e.defaultInterval = e.interval), e);
        }
        _addEventListeners() {
            (this._config.keyboard &&
                q.on(this._element, or, (e) => this._keydown(e)),
                this._config.pause === `hover` &&
                    (q.on(this._element, sr, () => this.pause()),
                    q.on(this._element, cr, () => this._maybeEnableCycle())),
                this._config.touch &&
                    qn.isSupported() &&
                    this._addTouchEventListeners());
        }
        _addTouchEventListeners() {
            for (let e of X.find(Sr, this._element))
                q.on(e, lr, (e) => e.preventDefault());
            let e = {
                leftCallback: () => this._slide(this._directionToOrder(nr)),
                rightCallback: () => this._slide(this._directionToOrder(rr)),
                endCallback: () => {
                    this._config.pause === `hover` &&
                        (this.pause(),
                        this.touchTimeout && clearTimeout(this.touchTimeout),
                        (this.touchTimeout = setTimeout(
                            () => this._maybeEnableCycle(),
                            $n + this._config.interval,
                        )));
                },
            };
            this._swipeHelper = new qn(this._element, e);
        }
        _keydown(e) {
            if (/input|textarea/i.test(e.target.tagName)) return;
            let t = Er[e.key];
            t && (e.preventDefault(), this._slide(this._directionToOrder(t)));
        }
        _getItemIndex(e) {
            return this._getItems().indexOf(e);
        }
        _setActiveIndicatorElement(e) {
            if (!this._indicatorsElement) return;
            let t = X.findOne(yr, this._indicatorsElement);
            (t.classList.remove(pr), t.removeAttribute(`aria-current`));
            let n = X.findOne(
                `[data-bs-slide-to="${e}"]`,
                this._indicatorsElement,
            );
            n && (n.classList.add(pr), n.setAttribute(`aria-current`, `true`));
        }
        _updateInterval() {
            let e = this._activeElement || this._getActive();
            if (!e) return;
            let t = Number.parseInt(e.getAttribute(`data-bs-interval`), 10);
            this._config.interval = t || this._config.defaultInterval;
        }
        _slide(e, t = null) {
            if (this._isSliding) return;
            let n = this._getActive(),
                r = e === er,
                i = t || Jt(this._getItems(), n, r, this._config.wrap);
            if (i === n) return;
            let a = this._getItemIndex(i),
                o = (t) =>
                    q.trigger(this._element, t, {
                        relatedTarget: i,
                        direction: this._orderToDirection(e),
                        from: this._getItemIndex(n),
                        to: a,
                    });
            if (o(ir).defaultPrevented || !n || !i) return;
            let s = !!this._interval;
            (this.pause(),
                (this._isSliding = !0),
                this._setActiveIndicatorElement(a),
                (this._activeElement = i));
            let c = r ? gr : hr,
                l = r ? _r : vr;
            (i.classList.add(l),
                Ut(i),
                n.classList.add(c),
                i.classList.add(c),
                this._queueCallback(
                    () => {
                        (i.classList.remove(c, l),
                            i.classList.add(pr),
                            n.classList.remove(pr, l, c),
                            (this._isSliding = !1),
                            o(ar));
                    },
                    n,
                    this._isAnimated(),
                ),
                s && this.cycle());
        }
        _isAnimated() {
            return this._element.classList.contains(mr);
        }
        _getActive() {
            return X.findOne(xr, this._element);
        }
        _getItems() {
            return X.find(br, this._element);
        }
        _clearInterval() {
            this._interval &&= (clearInterval(this._interval), null);
        }
        _directionToOrder(e) {
            return W() ? (e === nr ? tr : er) : e === nr ? er : tr;
        }
        _orderToDirection(e) {
            return W() ? (e === tr ? nr : rr) : e === tr ? rr : nr;
        }
        static jQueryInterface(t) {
            return this.each(function () {
                let n = e.getOrCreateInstance(this, t);
                if (typeof t == `number`) n.to(t);
                else if (typeof t == `string`) {
                    if (
                        n[t] === void 0 ||
                        t.startsWith(`_`) ||
                        t === `constructor`
                    )
                        throw TypeError(`No method named "${t}"`);
                    n[t]();
                }
            });
        }
    };
(q.on(document, dr, wr, function (e) {
    let t = X.getElementFromSelector(this);
    if (!t || !t.classList.contains(fr)) return;
    e.preventDefault();
    let n = kr.getOrCreateInstance(t),
        r = this.getAttribute(`data-bs-slide-to`);
    r
        ? (n.to(r), n._maybeEnableCycle())
        : J.getDataAttribute(this, `slide`) === `next`
          ? (n.next(), n._maybeEnableCycle())
          : (n.prev(), n._maybeEnableCycle());
}),
    q.on(window, ur, () => {
        let e = X.find(Tr);
        for (let t of e) kr.getOrCreateInstance(t);
    }),
    G(kr));
var Ar = `collapse`,
    jr = `.bs.collapse`,
    Mr = `.data-api`,
    Nr = `show${jr}`,
    Pr = `shown${jr}`,
    Fr = `hide${jr}`,
    Ir = `hidden${jr}`,
    Lr = `click${jr}${Mr}`,
    Rr = `show`,
    zr = `collapse`,
    Br = `collapsing`,
    Vr = `collapsed`,
    Hr = `:scope .${zr} .${zr}`,
    Ur = `collapse-horizontal`,
    Wr = `width`,
    Gr = `height`,
    Kr = `.collapse.show, .collapse.collapsing`,
    qr = `[data-bs-toggle="collapse"]`,
    Jr = { parent: null, toggle: !0 },
    Yr = { parent: `(null|element)`, toggle: `boolean` },
    Xr = class e extends Y {
        constructor(e, t) {
            (super(e, t),
                (this._isTransitioning = !1),
                (this._triggerArray = []));
            let n = X.find(qr);
            for (let e of n) {
                let t = X.getSelectorFromElement(e),
                    n = X.find(t).filter((e) => e === this._element);
                t !== null && n.length && this._triggerArray.push(e);
            }
            (this._initializeChildren(),
                this._config.parent ||
                    this._addAriaAndCollapsedClass(
                        this._triggerArray,
                        this._isShown(),
                    ),
                this._config.toggle && this.toggle());
        }
        static get Default() {
            return Jr;
        }
        static get DefaultType() {
            return Yr;
        }
        static get NAME() {
            return Ar;
        }
        toggle() {
            this._isShown() ? this.hide() : this.show();
        }
        show() {
            if (this._isTransitioning || this._isShown()) return;
            let t = [];
            if (
                (this._config.parent &&
                    (t = this._getFirstLevelChildren(Kr)
                        .filter((e) => e !== this._element)
                        .map((t) => e.getOrCreateInstance(t, { toggle: !1 }))),
                (t.length && t[0]._isTransitioning) ||
                    q.trigger(this._element, Nr).defaultPrevented)
            )
                return;
            for (let e of t) e.hide();
            let n = this._getDimension();
            (this._element.classList.remove(zr),
                this._element.classList.add(Br),
                (this._element.style[n] = 0),
                this._addAriaAndCollapsedClass(this._triggerArray, !0),
                (this._isTransitioning = !0));
            let r = () => {
                    ((this._isTransitioning = !1),
                        this._element.classList.remove(Br),
                        this._element.classList.add(zr, Rr),
                        (this._element.style[n] = ``),
                        q.trigger(this._element, Pr));
                },
                i = `scroll${n[0].toUpperCase() + n.slice(1)}`;
            (this._queueCallback(r, this._element, !0),
                (this._element.style[n] = `${this._element[i]}px`));
        }
        hide() {
            if (
                this._isTransitioning ||
                !this._isShown() ||
                q.trigger(this._element, Fr).defaultPrevented
            )
                return;
            let e = this._getDimension();
            ((this._element.style[e] =
                `${this._element.getBoundingClientRect()[e]}px`),
                Ut(this._element),
                this._element.classList.add(Br),
                this._element.classList.remove(zr, Rr));
            for (let e of this._triggerArray) {
                let t = X.getElementFromSelector(e);
                t &&
                    !this._isShown(t) &&
                    this._addAriaAndCollapsedClass([e], !1);
            }
            this._isTransitioning = !0;
            let t = () => {
                ((this._isTransitioning = !1),
                    this._element.classList.remove(Br),
                    this._element.classList.add(zr),
                    q.trigger(this._element, Ir));
            };
            ((this._element.style[e] = ``),
                this._queueCallback(t, this._element, !0));
        }
        _isShown(e = this._element) {
            return e.classList.contains(Rr);
        }
        _configAfterMerge(e) {
            return ((e.toggle = !!e.toggle), (e.parent = zt(e.parent)), e);
        }
        _getDimension() {
            return this._element.classList.contains(Ur) ? Wr : Gr;
        }
        _initializeChildren() {
            if (!this._config.parent) return;
            let e = this._getFirstLevelChildren(qr);
            for (let t of e) {
                let e = X.getElementFromSelector(t);
                e && this._addAriaAndCollapsedClass([t], this._isShown(e));
            }
        }
        _getFirstLevelChildren(e) {
            let t = X.find(Hr, this._config.parent);
            return X.find(e, this._config.parent).filter((e) => !t.includes(e));
        }
        _addAriaAndCollapsedClass(e, t) {
            if (e.length)
                for (let n of e)
                    (n.classList.toggle(Vr, !t),
                        n.setAttribute(`aria-expanded`, t));
        }
        static jQueryInterface(t) {
            let n = {};
            return (
                typeof t == `string` && /show|hide/.test(t) && (n.toggle = !1),
                this.each(function () {
                    let r = e.getOrCreateInstance(this, n);
                    if (typeof t == `string`) {
                        if (r[t] === void 0)
                            throw TypeError(`No method named "${t}"`);
                        r[t]();
                    }
                })
            );
        }
    };
(q.on(document, Lr, qr, function (e) {
    (e.target.tagName === `A` ||
        (e.delegateTarget && e.delegateTarget.tagName === `A`)) &&
        e.preventDefault();
    for (let e of X.getMultipleElementsFromSelector(this))
        Xr.getOrCreateInstance(e, { toggle: !1 }).toggle();
}),
    G(Xr));
var Zr = `dropdown`,
    Qr = `.bs.dropdown`,
    $r = `.data-api`,
    ei = `Escape`,
    ti = `Tab`,
    ni = `ArrowUp`,
    ri = `ArrowDown`,
    ii = 2,
    ai = `hide${Qr}`,
    oi = `hidden${Qr}`,
    si = `show${Qr}`,
    ci = `shown${Qr}`,
    li = `click${Qr}${$r}`,
    ui = `keydown${Qr}${$r}`,
    di = `keyup${Qr}${$r}`,
    fi = `show`,
    pi = `dropup`,
    mi = `dropend`,
    hi = `dropstart`,
    gi = `dropup-center`,
    _i = `dropdown-center`,
    vi = `[data-bs-toggle="dropdown"]:not(.disabled):not(:disabled)`,
    yi = `${vi}.${fi}`,
    bi = `.dropdown-menu`,
    xi = `.navbar`,
    Si = `.navbar-nav`,
    Ci = `.dropdown-menu .dropdown-item:not(.disabled):not(:disabled)`,
    wi = W() ? `top-end` : `top-start`,
    Ti = W() ? `top-start` : `top-end`,
    Ei = W() ? `bottom-end` : `bottom-start`,
    Di = W() ? `bottom-start` : `bottom-end`,
    Oi = W() ? `left-start` : `right-start`,
    ki = W() ? `right-start` : `left-start`,
    Ai = `top`,
    ji = `bottom`,
    Mi = {
        autoClose: !0,
        boundary: `clippingParents`,
        display: `dynamic`,
        offset: [0, 2],
        popperConfig: null,
        reference: `toggle`,
    },
    Ni = {
        autoClose: `(boolean|string)`,
        boundary: `(string|element)`,
        display: `string`,
        offset: `(array|string|function)`,
        popperConfig: `(null|object|function)`,
        reference: `(string|element|object)`,
    },
    Pi = class e extends Y {
        constructor(e, t) {
            (super(e, t),
                (this._popper = null),
                (this._parent = this._element.parentNode),
                (this._menu =
                    X.next(this._element, bi)[0] ||
                    X.prev(this._element, bi)[0] ||
                    X.findOne(bi, this._parent)),
                (this._inNavbar = this._detectNavbar()));
        }
        static get Default() {
            return Mi;
        }
        static get DefaultType() {
            return Ni;
        }
        static get NAME() {
            return Zr;
        }
        toggle() {
            return this._isShown() ? this.hide() : this.show();
        }
        show() {
            if (U(this._element) || this._isShown()) return;
            let e = { relatedTarget: this._element };
            if (!q.trigger(this._element, si, e).defaultPrevented) {
                if (
                    (this._createPopper(),
                    `ontouchstart` in document.documentElement &&
                        !this._parent.closest(Si))
                )
                    for (let e of [].concat(...document.body.children))
                        q.on(e, `mouseover`, Ht);
                (this._element.focus(),
                    this._element.setAttribute(`aria-expanded`, !0),
                    this._menu.classList.add(fi),
                    this._element.classList.add(fi),
                    q.trigger(this._element, ci, e));
            }
        }
        hide() {
            if (U(this._element) || !this._isShown()) return;
            let e = { relatedTarget: this._element };
            this._completeHide(e);
        }
        dispose() {
            (this._popper && this._popper.destroy(), super.dispose());
        }
        update() {
            ((this._inNavbar = this._detectNavbar()),
                this._popper && this._popper.update());
        }
        _completeHide(e) {
            if (!q.trigger(this._element, ai, e).defaultPrevented) {
                if (`ontouchstart` in document.documentElement)
                    for (let e of [].concat(...document.body.children))
                        q.off(e, `mouseover`, Ht);
                (this._popper && this._popper.destroy(),
                    this._menu.classList.remove(fi),
                    this._element.classList.remove(fi),
                    this._element.setAttribute(`aria-expanded`, `false`),
                    J.removeDataAttribute(this._menu, `popper`),
                    q.trigger(this._element, oi, e));
            }
        }
        _getConfig(e) {
            if (
                ((e = super._getConfig(e)),
                typeof e.reference == `object` &&
                    !H(e.reference) &&
                    typeof e.reference.getBoundingClientRect != `function`)
            )
                throw TypeError(
                    `${Zr.toUpperCase()}: Option "reference" provided type "object" without a required "getBoundingClientRect" method.`,
                );
            return e;
        }
        _createPopper() {
            if (Dt === void 0)
                throw TypeError(
                    `Bootstrap's dropdowns require Popper (https://popper.js.org/docs/v2/)`,
                );
            let e = this._element;
            this._config.reference === `parent`
                ? (e = this._parent)
                : H(this._config.reference)
                  ? (e = zt(this._config.reference))
                  : typeof this._config.reference == `object` &&
                    (e = this._config.reference);
            let t = this._getPopperConfig();
            this._popper = Et(e, this._menu, t);
        }
        _isShown() {
            return this._menu.classList.contains(fi);
        }
        _getPlacement() {
            let e = this._parent;
            if (e.classList.contains(mi)) return Oi;
            if (e.classList.contains(hi)) return ki;
            if (e.classList.contains(gi)) return Ai;
            if (e.classList.contains(_i)) return ji;
            let t =
                getComputedStyle(this._menu)
                    .getPropertyValue(`--bs-position`)
                    .trim() === `end`;
            return e.classList.contains(pi) ? (t ? Ti : wi) : t ? Di : Ei;
        }
        _detectNavbar() {
            return this._element.closest(xi) !== null;
        }
        _getOffset() {
            let { offset: e } = this._config;
            return typeof e == `string`
                ? e.split(`,`).map((e) => Number.parseInt(e, 10))
                : typeof e == `function`
                  ? (t) => e(t, this._element)
                  : e;
        }
        _getPopperConfig() {
            let e = {
                placement: this._getPlacement(),
                modifiers: [
                    {
                        name: `preventOverflow`,
                        options: { boundary: this._config.boundary },
                    },
                    { name: `offset`, options: { offset: this._getOffset() } },
                ],
            };
            return (
                (this._inNavbar || this._config.display === `static`) &&
                    (J.setDataAttribute(this._menu, `popper`, `static`),
                    (e.modifiers = [{ name: `applyStyles`, enabled: !1 }])),
                { ...e, ...K(this._config.popperConfig, [void 0, e]) }
            );
        }
        _selectMenuItem({ key: e, target: t }) {
            let n = X.find(Ci, this._menu).filter((e) => Bt(e));
            n.length && Jt(n, t, e === ri, !n.includes(t)).focus();
        }
        static jQueryInterface(t) {
            return this.each(function () {
                let n = e.getOrCreateInstance(this, t);
                if (typeof t == `string`) {
                    if (n[t] === void 0)
                        throw TypeError(`No method named "${t}"`);
                    n[t]();
                }
            });
        }
        static clearMenus(t) {
            if (t.button === ii || (t.type === `keyup` && t.key !== ti)) return;
            let n = X.find(yi);
            for (let r of n) {
                let n = e.getInstance(r);
                if (!n || n._config.autoClose === !1) continue;
                let i = t.composedPath(),
                    a = i.includes(n._menu);
                if (
                    i.includes(n._element) ||
                    (n._config.autoClose === `inside` && !a) ||
                    (n._config.autoClose === `outside` && a) ||
                    (n._menu.contains(t.target) &&
                        ((t.type === `keyup` && t.key === ti) ||
                            /input|select|option|textarea|form/i.test(
                                t.target.tagName,
                            )))
                )
                    continue;
                let o = { relatedTarget: n._element };
                (t.type === `click` && (o.clickEvent = t), n._completeHide(o));
            }
        }
        static dataApiKeydownHandler(t) {
            let n = /input|textarea/i.test(t.target.tagName),
                r = t.key === ei,
                i = [ni, ri].includes(t.key);
            if ((!i && !r) || (n && !r)) return;
            t.preventDefault();
            let a = this.matches(vi)
                    ? this
                    : X.prev(this, vi)[0] ||
                      X.next(this, vi)[0] ||
                      X.findOne(vi, t.delegateTarget.parentNode),
                o = e.getOrCreateInstance(a);
            i
                ? (t.stopPropagation(), o.show(), o._selectMenuItem(t))
                : o._isShown() && (t.stopPropagation(), o.hide(), a.focus());
        }
    };
(q.on(document, ui, vi, Pi.dataApiKeydownHandler),
    q.on(document, ui, bi, Pi.dataApiKeydownHandler),
    q.on(document, li, Pi.clearMenus),
    q.on(document, di, Pi.clearMenus),
    q.on(document, li, vi, function (e) {
        (e.preventDefault(), Pi.getOrCreateInstance(this).toggle());
    }),
    G(Pi));
var Fi = `backdrop`,
    Ii = `fade`,
    Li = `show`,
    Ri = `mousedown.bs.${Fi}`,
    zi = {
        className: `modal-backdrop`,
        clickCallback: null,
        isAnimated: !1,
        isVisible: !0,
        rootElement: `body`,
    },
    Bi = {
        className: `string`,
        clickCallback: `(function|null)`,
        isAnimated: `boolean`,
        isVisible: `boolean`,
        rootElement: `(element|string)`,
    },
    Vi = class extends gn {
        constructor(e) {
            (super(),
                (this._config = this._getConfig(e)),
                (this._isAppended = !1),
                (this._element = null));
        }
        static get Default() {
            return zi;
        }
        static get DefaultType() {
            return Bi;
        }
        static get NAME() {
            return Fi;
        }
        show(e) {
            if (!this._config.isVisible) {
                K(e);
                return;
            }
            this._append();
            let t = this._getElement();
            (this._config.isAnimated && Ut(t),
                t.classList.add(Li),
                this._emulateAnimation(() => {
                    K(e);
                }));
        }
        hide(e) {
            this._config.isVisible
                ? (this._getElement().classList.remove(Li),
                  this._emulateAnimation(() => {
                      (this.dispose(), K(e));
                  }))
                : K(e);
        }
        dispose() {
            this._isAppended &&=
                (q.off(this._element, Ri), this._element.remove(), !1);
        }
        _getElement() {
            if (!this._element) {
                let e = document.createElement(`div`);
                ((e.className = this._config.className),
                    this._config.isAnimated && e.classList.add(Ii),
                    (this._element = e));
            }
            return this._element;
        }
        _configAfterMerge(e) {
            return ((e.rootElement = zt(e.rootElement)), e);
        }
        _append() {
            if (this._isAppended) return;
            let e = this._getElement();
            (this._config.rootElement.append(e),
                q.on(e, Ri, () => {
                    K(this._config.clickCallback);
                }),
                (this._isAppended = !0));
        }
        _emulateAnimation(e) {
            qt(e, this._getElement(), this._config.isAnimated);
        }
    },
    Hi = `focustrap`,
    Ui = `.bs.focustrap`,
    Wi = `focusin${Ui}`,
    Gi = `keydown.tab${Ui}`,
    Ki = `Tab`,
    qi = `forward`,
    Ji = `backward`,
    Yi = { autofocus: !0, trapElement: null },
    Xi = { autofocus: `boolean`, trapElement: `element` },
    Zi = class extends gn {
        constructor(e) {
            (super(),
                (this._config = this._getConfig(e)),
                (this._isActive = !1),
                (this._lastTabNavDirection = null));
        }
        static get Default() {
            return Yi;
        }
        static get DefaultType() {
            return Xi;
        }
        static get NAME() {
            return Hi;
        }
        activate() {
            this._isActive ||=
                (this._config.autofocus && this._config.trapElement.focus(),
                q.off(document, Ui),
                q.on(document, Wi, (e) => this._handleFocusin(e)),
                q.on(document, Gi, (e) => this._handleKeydown(e)),
                !0);
        }
        deactivate() {
            this._isActive && ((this._isActive = !1), q.off(document, Ui));
        }
        _handleFocusin(e) {
            let { trapElement: t } = this._config;
            if (e.target === document || e.target === t || t.contains(e.target))
                return;
            let n = X.focusableChildren(t);
            n.length === 0
                ? t.focus()
                : this._lastTabNavDirection === Ji
                  ? n[n.length - 1].focus()
                  : n[0].focus();
        }
        _handleKeydown(e) {
            e.key === Ki && (this._lastTabNavDirection = e.shiftKey ? Ji : qi);
        }
    },
    Qi = `.fixed-top, .fixed-bottom, .is-fixed, .sticky-top`,
    $i = `.sticky-top`,
    ea = `padding-right`,
    ta = `margin-right`,
    na = class {
        constructor() {
            this._element = document.body;
        }
        getWidth() {
            let e = document.documentElement.clientWidth;
            return Math.abs(window.innerWidth - e);
        }
        hide() {
            let e = this.getWidth();
            (this._disableOverFlow(),
                this._setElementAttributes(this._element, ea, (t) => t + e),
                this._setElementAttributes(Qi, ea, (t) => t + e),
                this._setElementAttributes($i, ta, (t) => t - e));
        }
        reset() {
            (this._resetElementAttributes(this._element, `overflow`),
                this._resetElementAttributes(this._element, ea),
                this._resetElementAttributes(Qi, ea),
                this._resetElementAttributes($i, ta));
        }
        isOverflowing() {
            return this.getWidth() > 0;
        }
        _disableOverFlow() {
            (this._saveInitialAttribute(this._element, `overflow`),
                (this._element.style.overflow = `hidden`));
        }
        _setElementAttributes(e, t, n) {
            let r = this.getWidth();
            this._applyManipulationCallback(e, (e) => {
                if (
                    e !== this._element &&
                    window.innerWidth > e.clientWidth + r
                )
                    return;
                this._saveInitialAttribute(e, t);
                let i = window.getComputedStyle(e).getPropertyValue(t);
                e.style.setProperty(t, `${n(Number.parseFloat(i))}px`);
            });
        }
        _saveInitialAttribute(e, t) {
            let n = e.style.getPropertyValue(t);
            n && J.setDataAttribute(e, t, n);
        }
        _resetElementAttributes(e, t) {
            this._applyManipulationCallback(e, (e) => {
                let n = J.getDataAttribute(e, t);
                n === null
                    ? e.style.removeProperty(t)
                    : (J.removeDataAttribute(e, t), e.style.setProperty(t, n));
            });
        }
        _applyManipulationCallback(e, t) {
            if (H(e)) t(e);
            else for (let n of X.find(e, this._element)) t(n);
        }
    },
    ra = `modal`,
    Z = `.bs.modal`,
    ia = `.data-api`,
    aa = `Escape`,
    oa = `hide${Z}`,
    sa = `hidePrevented${Z}`,
    ca = `hidden${Z}`,
    la = `show${Z}`,
    ua = `shown${Z}`,
    da = `resize${Z}`,
    fa = `click.dismiss${Z}`,
    pa = `mousedown.dismiss${Z}`,
    ma = `keydown.dismiss${Z}`,
    ha = `click${Z}${ia}`,
    ga = `modal-open`,
    _a = `fade`,
    va = `show`,
    ya = `modal-static`,
    ba = `.modal.show`,
    xa = `.modal-dialog`,
    Sa = `.modal-body`,
    Ca = `[data-bs-toggle="modal"]`,
    wa = { backdrop: !0, focus: !0, keyboard: !0 },
    Ta = {
        backdrop: `(boolean|string)`,
        focus: `boolean`,
        keyboard: `boolean`,
    },
    Ea = class e extends Y {
        constructor(e, t) {
            (super(e, t),
                (this._dialog = X.findOne(xa, this._element)),
                (this._backdrop = this._initializeBackDrop()),
                (this._focustrap = this._initializeFocusTrap()),
                (this._isShown = !1),
                (this._isTransitioning = !1),
                (this._scrollBar = new na()),
                this._addEventListeners());
        }
        static get Default() {
            return wa;
        }
        static get DefaultType() {
            return Ta;
        }
        static get NAME() {
            return ra;
        }
        toggle(e) {
            return this._isShown ? this.hide() : this.show(e);
        }
        show(e) {
            this._isShown ||
                this._isTransitioning ||
                q.trigger(this._element, la, { relatedTarget: e })
                    .defaultPrevented ||
                ((this._isShown = !0),
                (this._isTransitioning = !0),
                this._scrollBar.hide(),
                document.body.classList.add(ga),
                this._adjustDialog(),
                this._backdrop.show(() => this._showElement(e)));
        }
        hide() {
            this._isShown &&
                !this._isTransitioning &&
                (q.trigger(this._element, oa).defaultPrevented ||
                    ((this._isShown = !1),
                    (this._isTransitioning = !0),
                    this._focustrap.deactivate(),
                    this._element.classList.remove(va),
                    this._queueCallback(
                        () => this._hideModal(),
                        this._element,
                        this._isAnimated(),
                    )));
        }
        dispose() {
            (q.off(window, Z),
                q.off(this._dialog, Z),
                this._backdrop.dispose(),
                this._focustrap.deactivate(),
                super.dispose());
        }
        handleUpdate() {
            this._adjustDialog();
        }
        _initializeBackDrop() {
            return new Vi({
                isVisible: !!this._config.backdrop,
                isAnimated: this._isAnimated(),
            });
        }
        _initializeFocusTrap() {
            return new Zi({ trapElement: this._element });
        }
        _showElement(e) {
            (document.body.contains(this._element) ||
                document.body.append(this._element),
                (this._element.style.display = `block`),
                this._element.removeAttribute(`aria-hidden`),
                this._element.setAttribute(`aria-modal`, !0),
                this._element.setAttribute(`role`, `dialog`),
                (this._element.scrollTop = 0));
            let t = X.findOne(Sa, this._dialog);
            (t && (t.scrollTop = 0),
                Ut(this._element),
                this._element.classList.add(va),
                this._queueCallback(
                    () => {
                        (this._config.focus && this._focustrap.activate(),
                            (this._isTransitioning = !1),
                            q.trigger(this._element, ua, { relatedTarget: e }));
                    },
                    this._dialog,
                    this._isAnimated(),
                ));
        }
        _addEventListeners() {
            (q.on(this._element, ma, (e) => {
                e.key === aa &&
                    (this._config.keyboard
                        ? this.hide()
                        : this._triggerBackdropTransition());
            }),
                q.on(window, da, () => {
                    this._isShown &&
                        !this._isTransitioning &&
                        this._adjustDialog();
                }),
                q.on(this._element, pa, (e) => {
                    q.one(this._element, fa, (t) => {
                        this._element === e.target &&
                            this._element === t.target &&
                            (this._config.backdrop === `static`
                                ? this._triggerBackdropTransition()
                                : this._config.backdrop && this.hide());
                    });
                }));
        }
        _hideModal() {
            ((this._element.style.display = `none`),
                this._element.setAttribute(`aria-hidden`, !0),
                this._element.removeAttribute(`aria-modal`),
                this._element.removeAttribute(`role`),
                (this._isTransitioning = !1),
                this._backdrop.hide(() => {
                    (document.body.classList.remove(ga),
                        this._resetAdjustments(),
                        this._scrollBar.reset(),
                        q.trigger(this._element, ca));
                }));
        }
        _isAnimated() {
            return this._element.classList.contains(_a);
        }
        _triggerBackdropTransition() {
            if (q.trigger(this._element, sa).defaultPrevented) return;
            let e =
                    this._element.scrollHeight >
                    document.documentElement.clientHeight,
                t = this._element.style.overflowY;
            t === `hidden` ||
                this._element.classList.contains(ya) ||
                (e || (this._element.style.overflowY = `hidden`),
                this._element.classList.add(ya),
                this._queueCallback(() => {
                    (this._element.classList.remove(ya),
                        this._queueCallback(() => {
                            this._element.style.overflowY = t;
                        }, this._dialog));
                }, this._dialog),
                this._element.focus());
        }
        _adjustDialog() {
            let e =
                    this._element.scrollHeight >
                    document.documentElement.clientHeight,
                t = this._scrollBar.getWidth(),
                n = t > 0;
            if (n && !e) {
                let e = W() ? `paddingLeft` : `paddingRight`;
                this._element.style[e] = `${t}px`;
            }
            if (!n && e) {
                let e = W() ? `paddingRight` : `paddingLeft`;
                this._element.style[e] = `${t}px`;
            }
        }
        _resetAdjustments() {
            ((this._element.style.paddingLeft = ``),
                (this._element.style.paddingRight = ``));
        }
        static jQueryInterface(t, n) {
            return this.each(function () {
                let r = e.getOrCreateInstance(this, t);
                if (typeof t == `string`) {
                    if (r[t] === void 0)
                        throw TypeError(`No method named "${t}"`);
                    r[t](n);
                }
            });
        }
    };
(q.on(document, ha, Ca, function (e) {
    let t = X.getElementFromSelector(this);
    ([`A`, `AREA`].includes(this.tagName) && e.preventDefault(),
        q.one(t, la, (e) => {
            e.defaultPrevented ||
                q.one(t, ca, () => {
                    Bt(this) && this.focus();
                });
        }));
    let n = X.findOne(ba);
    (n && Ea.getInstance(n).hide(), Ea.getOrCreateInstance(t).toggle(this));
}),
    yn(Ea),
    G(Ea));
var Da = `offcanvas`,
    Q = `.bs.offcanvas`,
    Oa = `.data-api`,
    ka = `load${Q}${Oa}`,
    Aa = `Escape`,
    ja = `show`,
    Ma = `showing`,
    Na = `hiding`,
    Pa = `offcanvas-backdrop`,
    Fa = `.offcanvas.show`,
    Ia = `show${Q}`,
    La = `shown${Q}`,
    Ra = `hide${Q}`,
    za = `hidePrevented${Q}`,
    Ba = `hidden${Q}`,
    Va = `resize${Q}`,
    Ha = `click${Q}${Oa}`,
    Ua = `keydown.dismiss${Q}`,
    Wa = `[data-bs-toggle="offcanvas"]`,
    Ga = { backdrop: !0, keyboard: !0, scroll: !1 },
    Ka = {
        backdrop: `(boolean|string)`,
        keyboard: `boolean`,
        scroll: `boolean`,
    },
    qa = class e extends Y {
        constructor(e, t) {
            (super(e, t),
                (this._isShown = !1),
                (this._backdrop = this._initializeBackDrop()),
                (this._focustrap = this._initializeFocusTrap()),
                this._addEventListeners());
        }
        static get Default() {
            return Ga;
        }
        static get DefaultType() {
            return Ka;
        }
        static get NAME() {
            return Da;
        }
        toggle(e) {
            return this._isShown ? this.hide() : this.show(e);
        }
        show(e) {
            this._isShown ||
                q.trigger(this._element, Ia, { relatedTarget: e })
                    .defaultPrevented ||
                ((this._isShown = !0),
                this._backdrop.show(),
                this._config.scroll || new na().hide(),
                this._element.setAttribute(`aria-modal`, !0),
                this._element.setAttribute(`role`, `dialog`),
                this._element.classList.add(Ma),
                this._queueCallback(
                    () => {
                        ((!this._config.scroll || this._config.backdrop) &&
                            this._focustrap.activate(),
                            this._element.classList.add(ja),
                            this._element.classList.remove(Ma),
                            q.trigger(this._element, La, { relatedTarget: e }));
                    },
                    this._element,
                    !0,
                ));
        }
        hide() {
            this._isShown &&
                !q.trigger(this._element, Ra).defaultPrevented &&
                (this._focustrap.deactivate(),
                this._element.blur(),
                (this._isShown = !1),
                this._element.classList.add(Na),
                this._backdrop.hide(),
                this._queueCallback(
                    () => {
                        (this._element.classList.remove(ja, Na),
                            this._element.removeAttribute(`aria-modal`),
                            this._element.removeAttribute(`role`),
                            this._config.scroll || new na().reset(),
                            q.trigger(this._element, Ba));
                    },
                    this._element,
                    !0,
                ));
        }
        dispose() {
            (this._backdrop.dispose(),
                this._focustrap.deactivate(),
                super.dispose());
        }
        _initializeBackDrop() {
            let e = () => {
                    this._config.backdrop === `static`
                        ? q.trigger(this._element, za)
                        : this.hide();
                },
                t = !!this._config.backdrop;
            return new Vi({
                className: Pa,
                isVisible: t,
                isAnimated: !0,
                rootElement: this._element.parentNode,
                clickCallback: t ? e : null,
            });
        }
        _initializeFocusTrap() {
            return new Zi({ trapElement: this._element });
        }
        _addEventListeners() {
            q.on(this._element, Ua, (e) => {
                e.key === Aa &&
                    (this._config.keyboard
                        ? this.hide()
                        : q.trigger(this._element, za));
            });
        }
        static jQueryInterface(t) {
            return this.each(function () {
                let n = e.getOrCreateInstance(this, t);
                if (typeof t == `string`) {
                    if (
                        n[t] === void 0 ||
                        t.startsWith(`_`) ||
                        t === `constructor`
                    )
                        throw TypeError(`No method named "${t}"`);
                    n[t](this);
                }
            });
        }
    };
(q.on(document, Ha, Wa, function (e) {
    let t = X.getElementFromSelector(this);
    if (([`A`, `AREA`].includes(this.tagName) && e.preventDefault(), U(this)))
        return;
    q.one(t, Ba, () => {
        Bt(this) && this.focus();
    });
    let n = X.findOne(Fa);
    (n && n !== t && qa.getInstance(n).hide(),
        qa.getOrCreateInstance(t).toggle(this));
}),
    q.on(window, ka, () => {
        for (let e of X.find(Fa)) qa.getOrCreateInstance(e).show();
    }),
    q.on(window, Va, () => {
        for (let e of X.find(`[aria-modal][class*=show][class*=offcanvas-]`))
            getComputedStyle(e).position !== `fixed` &&
                qa.getOrCreateInstance(e).hide();
    }),
    yn(qa),
    G(qa));
var Ja = {
        "*": [`class`, `dir`, `id`, `lang`, `role`, /^aria-[\w-]*$/i],
        a: [`target`, `href`, `title`, `rel`],
        area: [],
        b: [],
        br: [],
        col: [],
        code: [],
        dd: [],
        div: [],
        dl: [],
        dt: [],
        em: [],
        hr: [],
        h1: [],
        h2: [],
        h3: [],
        h4: [],
        h5: [],
        h6: [],
        i: [],
        img: [`src`, `srcset`, `alt`, `title`, `width`, `height`],
        li: [],
        ol: [],
        p: [],
        pre: [],
        s: [],
        small: [],
        span: [],
        sub: [],
        sup: [],
        strong: [],
        u: [],
        ul: [],
    },
    Ya = new Set([
        `background`,
        `cite`,
        `href`,
        `itemtype`,
        `longdesc`,
        `poster`,
        `src`,
        `xlink:href`,
    ]),
    Xa = /^(?!javascript:)(?:[a-z0-9+.-]+:|[^&:/?#]*(?:[/?#]|$))/i,
    Za = (e, t) => {
        let n = e.nodeName.toLowerCase();
        return t.includes(n)
            ? !Ya.has(n) || !!Xa.test(e.nodeValue)
            : t.filter((e) => e instanceof RegExp).some((e) => e.test(n));
    };
function Qa(e, t, n) {
    if (!e.length) return e;
    if (n && typeof n == `function`) return n(e);
    let r = new window.DOMParser().parseFromString(e, `text/html`),
        i = [].concat(...r.body.querySelectorAll(`*`));
    for (let e of i) {
        let n = e.nodeName.toLowerCase();
        if (!Object.keys(t).includes(n)) {
            e.remove();
            continue;
        }
        let r = [].concat(...e.attributes),
            i = [].concat(t[`*`] || [], t[n] || []);
        for (let t of r) Za(t, i) || e.removeAttribute(t.nodeName);
    }
    return r.body.innerHTML;
}
var $a = `TemplateFactory`,
    eo = {
        allowList: Ja,
        content: {},
        extraClass: ``,
        html: !1,
        sanitize: !0,
        sanitizeFn: null,
        template: `<div></div>`,
    },
    to = {
        allowList: `object`,
        content: `object`,
        extraClass: `(string|function)`,
        html: `boolean`,
        sanitize: `boolean`,
        sanitizeFn: `(null|function)`,
        template: `string`,
    },
    no = {
        entry: `(string|element|function|null)`,
        selector: `(string|element)`,
    },
    ro = class extends gn {
        constructor(e) {
            (super(), (this._config = this._getConfig(e)));
        }
        static get Default() {
            return eo;
        }
        static get DefaultType() {
            return to;
        }
        static get NAME() {
            return $a;
        }
        getContent() {
            return Object.values(this._config.content)
                .map((e) => this._resolvePossibleFunction(e))
                .filter(Boolean);
        }
        hasContent() {
            return this.getContent().length > 0;
        }
        changeContent(e) {
            return (
                this._checkContent(e),
                (this._config.content = { ...this._config.content, ...e }),
                this
            );
        }
        toHtml() {
            let e = document.createElement(`div`);
            e.innerHTML = this._maybeSanitize(this._config.template);
            for (let [t, n] of Object.entries(this._config.content))
                this._setContent(e, n, t);
            let t = e.children[0],
                n = this._resolvePossibleFunction(this._config.extraClass);
            return (n && t.classList.add(...n.split(` `)), t);
        }
        _typeCheckConfig(e) {
            (super._typeCheckConfig(e), this._checkContent(e.content));
        }
        _checkContent(e) {
            for (let [t, n] of Object.entries(e))
                super._typeCheckConfig({ selector: t, entry: n }, no);
        }
        _setContent(e, t, n) {
            let r = X.findOne(n, e);
            r &&
                ((t = this._resolvePossibleFunction(t)),
                t
                    ? H(t)
                        ? this._putElementInTemplate(zt(t), r)
                        : this._config.html
                          ? (r.innerHTML = this._maybeSanitize(t))
                          : (r.textContent = t)
                    : r.remove());
        }
        _maybeSanitize(e) {
            return this._config.sanitize
                ? Qa(e, this._config.allowList, this._config.sanitizeFn)
                : e;
        }
        _resolvePossibleFunction(e) {
            return K(e, [void 0, this]);
        }
        _putElementInTemplate(e, t) {
            this._config.html
                ? ((t.innerHTML = ``), t.append(e))
                : (t.textContent = e.textContent);
        }
    },
    io = `tooltip`,
    ao = new Set([`sanitize`, `allowList`, `sanitizeFn`]),
    oo = `fade`,
    so = `modal`,
    co = `show`,
    lo = `.tooltip-inner`,
    uo = `.${so}`,
    fo = `hide.bs.modal`,
    po = `hover`,
    mo = `focus`,
    ho = `click`,
    go = `manual`,
    _o = `hide`,
    vo = `hidden`,
    yo = `show`,
    bo = `shown`,
    xo = `inserted`,
    So = `click`,
    Co = `focusin`,
    wo = `focusout`,
    To = `mouseenter`,
    Eo = `mouseleave`,
    Do = {
        AUTO: `auto`,
        TOP: `top`,
        RIGHT: W() ? `left` : `right`,
        BOTTOM: `bottom`,
        LEFT: W() ? `right` : `left`,
    },
    Oo = {
        allowList: Ja,
        animation: !0,
        boundary: `clippingParents`,
        container: !1,
        customClass: ``,
        delay: 0,
        fallbackPlacements: [`top`, `right`, `bottom`, `left`],
        html: !1,
        offset: [0, 6],
        placement: `top`,
        popperConfig: null,
        sanitize: !0,
        sanitizeFn: null,
        selector: !1,
        template: `<div class="tooltip" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner"></div></div>`,
        title: ``,
        trigger: `hover focus`,
    },
    ko = {
        allowList: `object`,
        animation: `boolean`,
        boundary: `(string|element)`,
        container: `(string|element|boolean)`,
        customClass: `(string|function)`,
        delay: `(number|object)`,
        fallbackPlacements: `array`,
        html: `boolean`,
        offset: `(array|string|function)`,
        placement: `(string|function)`,
        popperConfig: `(null|object|function)`,
        sanitize: `boolean`,
        sanitizeFn: `(null|function)`,
        selector: `(string|boolean)`,
        template: `string`,
        title: `(string|element|function)`,
        trigger: `string`,
    },
    Ao = class e extends Y {
        constructor(e, t) {
            if (Dt === void 0)
                throw TypeError(
                    `Bootstrap's tooltips require Popper (https://popper.js.org/docs/v2/)`,
                );
            (super(e, t),
                (this._isEnabled = !0),
                (this._timeout = 0),
                (this._isHovered = null),
                (this._activeTrigger = {}),
                (this._popper = null),
                (this._templateFactory = null),
                (this._newContent = null),
                (this.tip = null),
                this._setListeners(),
                this._config.selector || this._fixTitle());
        }
        static get Default() {
            return Oo;
        }
        static get DefaultType() {
            return ko;
        }
        static get NAME() {
            return io;
        }
        enable() {
            this._isEnabled = !0;
        }
        disable() {
            this._isEnabled = !1;
        }
        toggleEnabled() {
            this._isEnabled = !this._isEnabled;
        }
        toggle() {
            this._isEnabled &&
                (this._isShown() ? this._leave() : this._enter());
        }
        dispose() {
            (clearTimeout(this._timeout),
                q.off(this._element.closest(uo), fo, this._hideModalHandler),
                this._element.getAttribute(`data-bs-original-title`) &&
                    this._element.setAttribute(
                        `title`,
                        this._element.getAttribute(`data-bs-original-title`),
                    ),
                this._disposePopper(),
                super.dispose());
        }
        show() {
            if (this._element.style.display === `none`)
                throw Error(`Please use show on visible elements`);
            if (!(this._isWithContent() && this._isEnabled)) return;
            let e = q.trigger(this._element, this.constructor.eventName(yo)),
                t = (
                    Vt(this._element) ||
                    this._element.ownerDocument.documentElement
                ).contains(this._element);
            if (e.defaultPrevented || !t) return;
            this._disposePopper();
            let n = this._getTipElement();
            this._element.setAttribute(
                `aria-describedby`,
                n.getAttribute(`id`),
            );
            let { container: r } = this._config;
            if (
                (this._element.ownerDocument.documentElement.contains(
                    this.tip,
                ) ||
                    (r.append(n),
                    q.trigger(this._element, this.constructor.eventName(xo))),
                (this._popper = this._createPopper(n)),
                n.classList.add(co),
                `ontouchstart` in document.documentElement)
            )
                for (let e of [].concat(...document.body.children))
                    q.on(e, `mouseover`, Ht);
            this._queueCallback(
                () => {
                    (q.trigger(this._element, this.constructor.eventName(bo)),
                        this._isHovered === !1 && this._leave(),
                        (this._isHovered = !1));
                },
                this.tip,
                this._isAnimated(),
            );
        }
        hide() {
            if (
                this._isShown() &&
                !q.trigger(this._element, this.constructor.eventName(_o))
                    .defaultPrevented
            ) {
                if (
                    (this._getTipElement().classList.remove(co),
                    `ontouchstart` in document.documentElement)
                )
                    for (let e of [].concat(...document.body.children))
                        q.off(e, `mouseover`, Ht);
                ((this._activeTrigger[ho] = !1),
                    (this._activeTrigger[mo] = !1),
                    (this._activeTrigger[po] = !1),
                    (this._isHovered = null),
                    this._queueCallback(
                        () => {
                            this._isWithActiveTrigger() ||
                                (this._isHovered || this._disposePopper(),
                                this._element.removeAttribute(
                                    `aria-describedby`,
                                ),
                                q.trigger(
                                    this._element,
                                    this.constructor.eventName(vo),
                                ));
                        },
                        this.tip,
                        this._isAnimated(),
                    ));
            }
        }
        update() {
            this._popper && this._popper.update();
        }
        _isWithContent() {
            return !!this._getTitle();
        }
        _getTipElement() {
            return (
                (this.tip ||= this._createTipElement(
                    this._newContent || this._getContentForTemplate(),
                )),
                this.tip
            );
        }
        _createTipElement(e) {
            let t = this._getTemplateFactory(e).toHtml();
            if (!t) return null;
            (t.classList.remove(oo, co),
                t.classList.add(`bs-${this.constructor.NAME}-auto`));
            let n = It(this.constructor.NAME).toString();
            return (
                t.setAttribute(`id`, n),
                this._isAnimated() && t.classList.add(oo),
                t
            );
        }
        setContent(e) {
            ((this._newContent = e),
                this._isShown() && (this._disposePopper(), this.show()));
        }
        _getTemplateFactory(e) {
            return (
                this._templateFactory
                    ? this._templateFactory.changeContent(e)
                    : (this._templateFactory = new ro({
                          ...this._config,
                          content: e,
                          extraClass: this._resolvePossibleFunction(
                              this._config.customClass,
                          ),
                      })),
                this._templateFactory
            );
        }
        _getContentForTemplate() {
            return { [lo]: this._getTitle() };
        }
        _getTitle() {
            return (
                this._resolvePossibleFunction(this._config.title) ||
                this._element.getAttribute(`data-bs-original-title`)
            );
        }
        _initializeOnDelegatedTarget(e) {
            return this.constructor.getOrCreateInstance(
                e.delegateTarget,
                this._getDelegateConfig(),
            );
        }
        _isAnimated() {
            return (
                this._config.animation ||
                (this.tip && this.tip.classList.contains(oo))
            );
        }
        _isShown() {
            return this.tip && this.tip.classList.contains(co);
        }
        _createPopper(e) {
            let t =
                Do[
                    K(this._config.placement, [
                        this,
                        e,
                        this._element,
                    ]).toUpperCase()
                ];
            return Et(this._element, e, this._getPopperConfig(t));
        }
        _getOffset() {
            let { offset: e } = this._config;
            return typeof e == `string`
                ? e.split(`,`).map((e) => Number.parseInt(e, 10))
                : typeof e == `function`
                  ? (t) => e(t, this._element)
                  : e;
        }
        _resolvePossibleFunction(e) {
            return K(e, [this._element, this._element]);
        }
        _getPopperConfig(e) {
            let t = {
                placement: e,
                modifiers: [
                    {
                        name: `flip`,
                        options: {
                            fallbackPlacements: this._config.fallbackPlacements,
                        },
                    },
                    { name: `offset`, options: { offset: this._getOffset() } },
                    {
                        name: `preventOverflow`,
                        options: { boundary: this._config.boundary },
                    },
                    {
                        name: `arrow`,
                        options: { element: `.${this.constructor.NAME}-arrow` },
                    },
                    {
                        name: `preSetPlacement`,
                        enabled: !0,
                        phase: `beforeMain`,
                        fn: (e) => {
                            this._getTipElement().setAttribute(
                                `data-popper-placement`,
                                e.state.placement,
                            );
                        },
                    },
                ],
            };
            return { ...t, ...K(this._config.popperConfig, [void 0, t]) };
        }
        _setListeners() {
            let e = this._config.trigger.split(` `);
            for (let t of e)
                if (t === `click`)
                    q.on(
                        this._element,
                        this.constructor.eventName(So),
                        this._config.selector,
                        (e) => {
                            let t = this._initializeOnDelegatedTarget(e);
                            ((t._activeTrigger[ho] = !(
                                t._isShown() && t._activeTrigger[ho]
                            )),
                                t.toggle());
                        },
                    );
                else if (t !== go) {
                    let e =
                            t === po
                                ? this.constructor.eventName(To)
                                : this.constructor.eventName(Co),
                        n =
                            t === po
                                ? this.constructor.eventName(Eo)
                                : this.constructor.eventName(wo);
                    (q.on(this._element, e, this._config.selector, (e) => {
                        let t = this._initializeOnDelegatedTarget(e);
                        ((t._activeTrigger[e.type === `focusin` ? mo : po] =
                            !0),
                            t._enter());
                    }),
                        q.on(this._element, n, this._config.selector, (e) => {
                            let t = this._initializeOnDelegatedTarget(e);
                            ((t._activeTrigger[
                                e.type === `focusout` ? mo : po
                            ] = t._element.contains(e.relatedTarget)),
                                t._leave());
                        }));
                }
            ((this._hideModalHandler = () => {
                this._element && this.hide();
            }),
                q.on(this._element.closest(uo), fo, this._hideModalHandler));
        }
        _fixTitle() {
            let e = this._element.getAttribute(`title`);
            e &&
                (!this._element.getAttribute(`aria-label`) &&
                    !this._element.textContent.trim() &&
                    this._element.setAttribute(`aria-label`, e),
                this._element.setAttribute(`data-bs-original-title`, e),
                this._element.removeAttribute(`title`));
        }
        _enter() {
            this._isShown() || this._isHovered
                ? (this._isHovered = !0)
                : ((this._isHovered = !0),
                  this._setTimeout(() => {
                      this._isHovered && this.show();
                  }, this._config.delay.show));
        }
        _leave() {
            this._isWithActiveTrigger() ||
                ((this._isHovered = !1),
                this._setTimeout(() => {
                    this._isHovered || this.hide();
                }, this._config.delay.hide));
        }
        _setTimeout(e, t) {
            (clearTimeout(this._timeout), (this._timeout = setTimeout(e, t)));
        }
        _isWithActiveTrigger() {
            return Object.values(this._activeTrigger).includes(!0);
        }
        _getConfig(e) {
            let t = J.getDataAttributes(this._element);
            for (let e of Object.keys(t)) ao.has(e) && delete t[e];
            return (
                (e = { ...t, ...(typeof e == `object` && e ? e : {}) }),
                (e = this._mergeConfigObj(e)),
                (e = this._configAfterMerge(e)),
                this._typeCheckConfig(e),
                e
            );
        }
        _configAfterMerge(e) {
            return (
                (e.container =
                    e.container === !1 ? document.body : zt(e.container)),
                typeof e.delay == `number` &&
                    (e.delay = { show: e.delay, hide: e.delay }),
                typeof e.title == `number` && (e.title = e.title.toString()),
                typeof e.content == `number` &&
                    (e.content = e.content.toString()),
                e
            );
        }
        _getDelegateConfig() {
            let e = {};
            for (let [t, n] of Object.entries(this._config))
                this.constructor.Default[t] !== n && (e[t] = n);
            return ((e.selector = !1), (e.trigger = `manual`), e);
        }
        _disposePopper() {
            ((this._popper &&= (this._popper.destroy(), null)),
                (this.tip &&= (this.tip.remove(), null)));
        }
        static jQueryInterface(t) {
            return this.each(function () {
                let n = e.getOrCreateInstance(this, t);
                if (typeof t == `string`) {
                    if (n[t] === void 0)
                        throw TypeError(`No method named "${t}"`);
                    n[t]();
                }
            });
        }
    };
G(Ao);
var jo = `popover`,
    Mo = `.popover-header`,
    No = `.popover-body`,
    Po = {
        ...Ao.Default,
        content: ``,
        offset: [0, 8],
        placement: `right`,
        template: `<div class="popover" role="tooltip"><div class="popover-arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>`,
        trigger: `click`,
    },
    Fo = { ...Ao.DefaultType, content: `(null|string|element|function)` },
    Io = class e extends Ao {
        static get Default() {
            return Po;
        }
        static get DefaultType() {
            return Fo;
        }
        static get NAME() {
            return jo;
        }
        _isWithContent() {
            return this._getTitle() || this._getContent();
        }
        _getContentForTemplate() {
            return { [Mo]: this._getTitle(), [No]: this._getContent() };
        }
        _getContent() {
            return this._resolvePossibleFunction(this._config.content);
        }
        static jQueryInterface(t) {
            return this.each(function () {
                let n = e.getOrCreateInstance(this, t);
                if (typeof t == `string`) {
                    if (n[t] === void 0)
                        throw TypeError(`No method named "${t}"`);
                    n[t]();
                }
            });
        }
    };
G(Io);
var Lo = `scrollspy`,
    Ro = `.bs.scrollspy`,
    zo = `.data-api`,
    Bo = `activate${Ro}`,
    Vo = `click${Ro}`,
    Ho = `load${Ro}${zo}`,
    Uo = `dropdown-item`,
    Wo = `active`,
    Go = `[data-bs-spy="scroll"]`,
    Ko = `[href]`,
    qo = `.nav, .list-group`,
    Jo = `.nav-link`,
    Yo = `${Jo}, .nav-item > ${Jo}, .list-group-item`,
    Xo = `.dropdown`,
    Zo = `.dropdown-toggle`,
    Qo = {
        offset: null,
        rootMargin: `0px 0px -25%`,
        smoothScroll: !1,
        target: null,
        threshold: [0.1, 0.5, 1],
    },
    $o = {
        offset: `(number|null)`,
        rootMargin: `string`,
        smoothScroll: `boolean`,
        target: `element`,
        threshold: `array`,
    },
    es = class e extends Y {
        constructor(e, t) {
            (super(e, t),
                (this._targetLinks = new Map()),
                (this._observableSections = new Map()),
                (this._rootElement =
                    getComputedStyle(this._element).overflowY === `visible`
                        ? null
                        : this._element),
                (this._activeTarget = null),
                (this._observer = null),
                (this._previousScrollData = {
                    visibleEntryTop: 0,
                    parentScrollTop: 0,
                }),
                this.refresh());
        }
        static get Default() {
            return Qo;
        }
        static get DefaultType() {
            return $o;
        }
        static get NAME() {
            return Lo;
        }
        refresh() {
            (this._initializeTargetsAndObservables(),
                this._maybeEnableSmoothScroll(),
                this._observer
                    ? this._observer.disconnect()
                    : (this._observer = this._getNewObserver()));
            for (let e of this._observableSections.values())
                this._observer.observe(e);
        }
        dispose() {
            (this._observer.disconnect(), super.dispose());
        }
        _configAfterMerge(e) {
            return (
                (e.target = zt(e.target) || document.body),
                (e.rootMargin = e.offset
                    ? `${e.offset}px 0px -30%`
                    : e.rootMargin),
                typeof e.threshold == `string` &&
                    (e.threshold = e.threshold
                        .split(`,`)
                        .map((e) => Number.parseFloat(e))),
                e
            );
        }
        _maybeEnableSmoothScroll() {
            this._config.smoothScroll &&
                (q.off(this._config.target, Vo),
                q.on(this._config.target, Vo, Ko, (e) => {
                    let t = this._observableSections.get(e.target.hash);
                    if (t) {
                        e.preventDefault();
                        let n = this._rootElement || window,
                            r = t.offsetTop - this._element.offsetTop;
                        if (n.scrollTo) {
                            n.scrollTo({ top: r, behavior: `smooth` });
                            return;
                        }
                        n.scrollTop = r;
                    }
                }));
        }
        _getNewObserver() {
            let e = {
                root: this._rootElement,
                threshold: this._config.threshold,
                rootMargin: this._config.rootMargin,
            };
            return new IntersectionObserver(
                (e) => this._observerCallback(e),
                e,
            );
        }
        _observerCallback(e) {
            let t = (e) => this._targetLinks.get(`#${e.target.id}`),
                n = (e) => {
                    ((this._previousScrollData.visibleEntryTop =
                        e.target.offsetTop),
                        this._process(t(e)));
                },
                r = (this._rootElement || document.documentElement).scrollTop,
                i = r >= this._previousScrollData.parentScrollTop;
            this._previousScrollData.parentScrollTop = r;
            for (let a of e) {
                if (!a.isIntersecting) {
                    ((this._activeTarget = null), this._clearActiveClass(t(a)));
                    continue;
                }
                let e =
                    a.target.offsetTop >=
                    this._previousScrollData.visibleEntryTop;
                if (i && e) {
                    if ((n(a), !r)) return;
                } else !i && !e && n(a);
            }
        }
        _initializeTargetsAndObservables() {
            ((this._targetLinks = new Map()),
                (this._observableSections = new Map()));
            let e = X.find(Ko, this._config.target);
            for (let t of e) {
                if (!t.hash || U(t)) continue;
                let e = X.findOne(decodeURI(t.hash), this._element);
                Bt(e) &&
                    (this._targetLinks.set(decodeURI(t.hash), t),
                    this._observableSections.set(t.hash, e));
            }
        }
        _process(e) {
            this._activeTarget !== e &&
                (this._clearActiveClass(this._config.target),
                (this._activeTarget = e),
                e.classList.add(Wo),
                this._activateParents(e),
                q.trigger(this._element, Bo, { relatedTarget: e }));
        }
        _activateParents(e) {
            if (e.classList.contains(Uo))
                X.findOne(Zo, e.closest(Xo)).classList.add(Wo);
            else
                for (let t of X.parents(e, qo))
                    for (let e of X.prev(t, Yo)) e.classList.add(Wo);
        }
        _clearActiveClass(e) {
            e.classList.remove(Wo);
            let t = X.find(`${Ko}.${Wo}`, e);
            for (let e of t) e.classList.remove(Wo);
        }
        static jQueryInterface(t) {
            return this.each(function () {
                let n = e.getOrCreateInstance(this, t);
                if (typeof t == `string`) {
                    if (
                        n[t] === void 0 ||
                        t.startsWith(`_`) ||
                        t === `constructor`
                    )
                        throw TypeError(`No method named "${t}"`);
                    n[t]();
                }
            });
        }
    };
(q.on(window, Ho, () => {
    for (let e of X.find(Go)) es.getOrCreateInstance(e);
}),
    G(es));
var ts = `tab`,
    ns = `.bs.tab`,
    rs = `hide${ns}`,
    is = `hidden${ns}`,
    as = `show${ns}`,
    os = `shown${ns}`,
    ss = `click${ns}`,
    cs = `keydown${ns}`,
    ls = `load${ns}`,
    us = `ArrowLeft`,
    ds = `ArrowRight`,
    fs = `ArrowUp`,
    ps = `ArrowDown`,
    ms = `Home`,
    hs = `End`,
    gs = `active`,
    _s = `fade`,
    vs = `show`,
    ys = `dropdown`,
    bs = `.dropdown-toggle`,
    xs = `.dropdown-menu`,
    Ss = `:not(${bs})`,
    Cs = `.list-group, .nav, [role="tablist"]`,
    ws = `.nav-item, .list-group-item`,
    Ts = `.nav-link${Ss}, .list-group-item${Ss}, [role="tab"]${Ss}`,
    Es = `[data-bs-toggle="tab"], [data-bs-toggle="pill"], [data-bs-toggle="list"]`,
    Ds = `${Ts}, ${Es}`,
    Os = `.${gs}[data-bs-toggle="tab"], .${gs}[data-bs-toggle="pill"], .${gs}[data-bs-toggle="list"]`,
    ks = class e extends Y {
        constructor(e) {
            (super(e),
                (this._parent = this._element.closest(Cs)),
                this._parent &&
                    (this._setInitialAttributes(
                        this._parent,
                        this._getChildren(),
                    ),
                    q.on(this._element, cs, (e) => this._keydown(e))));
        }
        static get NAME() {
            return ts;
        }
        show() {
            let e = this._element;
            if (this._elemIsActive(e)) return;
            let t = this._getActiveElem(),
                n = t ? q.trigger(t, rs, { relatedTarget: e }) : null;
            q.trigger(e, as, { relatedTarget: t }).defaultPrevented ||
                (n && n.defaultPrevented) ||
                (this._deactivate(t, e), this._activate(e, t));
        }
        _activate(e, t) {
            e &&
                (e.classList.add(gs),
                this._activate(X.getElementFromSelector(e)),
                this._queueCallback(
                    () => {
                        e.getAttribute(`role`) === `tab`
                            ? (e.removeAttribute(`tabindex`),
                              e.setAttribute(`aria-selected`, !0),
                              this._toggleDropDown(e, !0),
                              q.trigger(e, os, { relatedTarget: t }))
                            : e.classList.add(vs);
                    },
                    e,
                    e.classList.contains(_s),
                ));
        }
        _deactivate(e, t) {
            e &&
                (e.classList.remove(gs),
                e.blur(),
                this._deactivate(X.getElementFromSelector(e)),
                this._queueCallback(
                    () => {
                        e.getAttribute(`role`) === `tab`
                            ? (e.setAttribute(`aria-selected`, !1),
                              e.setAttribute(`tabindex`, `-1`),
                              this._toggleDropDown(e, !1),
                              q.trigger(e, is, { relatedTarget: t }))
                            : e.classList.remove(vs);
                    },
                    e,
                    e.classList.contains(_s),
                ));
        }
        _keydown(t) {
            if (![us, ds, fs, ps, ms, hs].includes(t.key)) return;
            (t.stopPropagation(), t.preventDefault());
            let n = this._getChildren().filter((e) => !U(e)),
                r;
            if ([ms, hs].includes(t.key))
                r = n[t.key === ms ? 0 : n.length - 1];
            else {
                let e = [ds, ps].includes(t.key);
                r = Jt(n, t.target, e, !0);
            }
            r &&
                (r.focus({ preventScroll: !0 }),
                e.getOrCreateInstance(r).show());
        }
        _getChildren() {
            return X.find(Ds, this._parent);
        }
        _getActiveElem() {
            return (
                this._getChildren().find((e) => this._elemIsActive(e)) || null
            );
        }
        _setInitialAttributes(e, t) {
            this._setAttributeIfNotExists(e, `role`, `tablist`);
            for (let e of t) this._setInitialAttributesOnChild(e);
        }
        _setInitialAttributesOnChild(e) {
            e = this._getInnerElement(e);
            let t = this._elemIsActive(e),
                n = this._getOuterElement(e);
            (e.setAttribute(`aria-selected`, t),
                n !== e &&
                    this._setAttributeIfNotExists(n, `role`, `presentation`),
                t || e.setAttribute(`tabindex`, `-1`),
                this._setAttributeIfNotExists(e, `role`, `tab`),
                this._setInitialAttributesOnTargetPanel(e));
        }
        _setInitialAttributesOnTargetPanel(e) {
            let t = X.getElementFromSelector(e);
            t &&
                (this._setAttributeIfNotExists(t, `role`, `tabpanel`),
                e.id &&
                    this._setAttributeIfNotExists(
                        t,
                        `aria-labelledby`,
                        `${e.id}`,
                    ));
        }
        _toggleDropDown(e, t) {
            let n = this._getOuterElement(e);
            if (!n.classList.contains(ys)) return;
            let r = (e, r) => {
                let i = X.findOne(e, n);
                i && i.classList.toggle(r, t);
            };
            (r(bs, gs), r(xs, vs), n.setAttribute(`aria-expanded`, t));
        }
        _setAttributeIfNotExists(e, t, n) {
            e.hasAttribute(t) || e.setAttribute(t, n);
        }
        _elemIsActive(e) {
            return e.classList.contains(gs);
        }
        _getInnerElement(e) {
            return e.matches(Ds) ? e : X.findOne(Ds, e);
        }
        _getOuterElement(e) {
            return e.closest(ws) || e;
        }
        static jQueryInterface(t) {
            return this.each(function () {
                let n = e.getOrCreateInstance(this);
                if (typeof t == `string`) {
                    if (
                        n[t] === void 0 ||
                        t.startsWith(`_`) ||
                        t === `constructor`
                    )
                        throw TypeError(`No method named "${t}"`);
                    n[t]();
                }
            });
        }
    };
(q.on(document, ss, Es, function (e) {
    ([`A`, `AREA`].includes(this.tagName) && e.preventDefault(),
        !U(this) && ks.getOrCreateInstance(this).show());
}),
    q.on(window, ls, () => {
        for (let e of X.find(Os)) ks.getOrCreateInstance(e);
    }),
    G(ks));
var As = `toast`,
    js = `.bs.toast`,
    Ms = `mouseover${js}`,
    Ns = `mouseout${js}`,
    Ps = `focusin${js}`,
    Fs = `focusout${js}`,
    Is = `hide${js}`,
    Ls = `hidden${js}`,
    Rs = `show${js}`,
    zs = `shown${js}`,
    Bs = `fade`,
    Vs = `hide`,
    Hs = `show`,
    Us = `showing`,
    Ws = { animation: `boolean`, autohide: `boolean`, delay: `number` },
    Gs = { animation: !0, autohide: !0, delay: 5e3 },
    Ks = class e extends Y {
        constructor(e, t) {
            (super(e, t),
                (this._timeout = null),
                (this._hasMouseInteraction = !1),
                (this._hasKeyboardInteraction = !1),
                this._setListeners());
        }
        static get Default() {
            return Gs;
        }
        static get DefaultType() {
            return Ws;
        }
        static get NAME() {
            return As;
        }
        show() {
            q.trigger(this._element, Rs).defaultPrevented ||
                (this._clearTimeout(),
                this._config.animation && this._element.classList.add(Bs),
                this._element.classList.remove(Vs),
                Ut(this._element),
                this._element.classList.add(Hs, Us),
                this._queueCallback(
                    () => {
                        (this._element.classList.remove(Us),
                            q.trigger(this._element, zs),
                            this._maybeScheduleHide());
                    },
                    this._element,
                    this._config.animation,
                ));
        }
        hide() {
            this.isShown() &&
                !q.trigger(this._element, Is).defaultPrevented &&
                (this._element.classList.add(Us),
                this._queueCallback(
                    () => {
                        (this._element.classList.add(Vs),
                            this._element.classList.remove(Us, Hs),
                            q.trigger(this._element, Ls));
                    },
                    this._element,
                    this._config.animation,
                ));
        }
        dispose() {
            (this._clearTimeout(),
                this.isShown() && this._element.classList.remove(Hs),
                super.dispose());
        }
        isShown() {
            return this._element.classList.contains(Hs);
        }
        _maybeScheduleHide() {
            this._config.autohide &&
                (this._hasMouseInteraction ||
                    this._hasKeyboardInteraction ||
                    (this._timeout = setTimeout(() => {
                        this.hide();
                    }, this._config.delay)));
        }
        _onInteraction(e, t) {
            switch (e.type) {
                case `mouseover`:
                case `mouseout`:
                    this._hasMouseInteraction = t;
                    break;
                case `focusin`:
                case `focusout`:
                    this._hasKeyboardInteraction = t;
            }
            if (t) {
                this._clearTimeout();
                return;
            }
            let n = e.relatedTarget;
            this._element === n ||
                this._element.contains(n) ||
                this._maybeScheduleHide();
        }
        _setListeners() {
            (q.on(this._element, Ms, (e) => this._onInteraction(e, !0)),
                q.on(this._element, Ns, (e) => this._onInteraction(e, !1)),
                q.on(this._element, Ps, (e) => this._onInteraction(e, !0)),
                q.on(this._element, Fs, (e) => this._onInteraction(e, !1)));
        }
        _clearTimeout() {
            (clearTimeout(this._timeout), (this._timeout = null));
        }
        static jQueryInterface(t) {
            return this.each(function () {
                let n = e.getOrCreateInstance(this, t);
                if (typeof t == `string`) {
                    if (n[t] === void 0)
                        throw TypeError(`No method named "${t}"`);
                    n[t](this);
                }
            });
        }
    };
(yn(Ks), G(Ks));
var qs = `sidebarCollapsed`,
    Js = () => document.getElementById(`sidebar`),
    Ys = () => document.getElementById(`mainWrapper`),
    Xs = () => document.getElementById(`sidebarOverlay`);
function Zs() {
    return window.innerWidth <= 768;
}
function Qs(e) {
    let t = Js(),
        n = Ys();
    if (t) {
        (t.classList.toggle(`collapsed`, e),
            n?.classList.toggle(`full-width`, e));
        try {
            localStorage.setItem(qs, String(e));
        } catch {}
    }
}
function $s() {
    let e = Js();
    e && Qs(!e.classList.contains(`collapsed`));
}
function ec() {
    Qs(!0);
}
function tc() {
    Qs(!1);
}
function nc(e) {
    (Js()?.classList.toggle(`active`, e), Xs()?.classList.toggle(`active`, e));
}
function rc() {
    nc(!0);
}
function ic() {
    nc(!1);
}
function ac() {
    let e = Js();
    if (!e || Zs()) return;
    let t;
    try {
        t = localStorage.getItem(qs);
    } catch {
        return;
    }
    t === `true` &&
        (e.classList.add(`collapsed`), Ys()?.classList.add(`full-width`));
}
var oc = {
    toggleSidebar: $s,
    collapseSidebar: ec,
    expandSidebar: tc,
    openMobileSidebar: rc,
    closeMobileSidebar: ic,
    setCollapsed: Qs,
    isMobile: Zs,
};
function sc() {
    let e = document.getElementById(`sidebar`),
        t = document.getElementById(`sidebarToggle`),
        n = document.getElementById(`sidebarClose`),
        r = document.getElementById(`sidebarOverlay`),
        i = document.getElementById(`mainWrapper`);
    if (!e) return;
    (ac(),
        t?.addEventListener(`click`, function () {
            Zs() ? rc() : $s();
        }),
        n?.addEventListener(`click`, ic),
        r?.addEventListener(`click`, ic),
        document.addEventListener(`keydown`, function (t) {
            t.key === `Escape` && e.classList.contains(`active`) && ic();
        }));
    let a;
    window.addEventListener(`resize`, function () {
        (clearTimeout(a),
            (a = setTimeout(function () {
                Zs()
                    ? (e.classList.remove(`collapsed`),
                      i?.classList.remove(`full-width`))
                    : (nc(!1), ac());
            }, 250)));
    });
}
function cc() {
    let e = document.getElementById(`searchToggle`),
        t = document.getElementById(`searchForm`),
        n = document.getElementById(`searchInput`),
        r = document.getElementById(`closeSearch`),
        i = document.getElementById(`searchBackdrop`);
    if (!e || !t) return;
    function a() {
        (t.classList.remove(`active`),
            i?.classList.remove(`active`),
            (e.style.visibility = `visible`),
            n && (n.value = ``));
    }
    (e.addEventListener(`click`, function (r) {
        (r.stopPropagation(),
            t.classList.add(`active`),
            i?.classList.add(`active`),
            (e.style.visibility = `hidden`),
            setTimeout(() => n?.focus(), 300));
    }),
        r?.addEventListener(`click`, function (e) {
            (e.stopPropagation(), a());
        }),
        i?.addEventListener(`click`, a),
        t.addEventListener(`click`, (e) => e.stopPropagation()),
        document.addEventListener(`keydown`, function (e) {
            e.key === `Escape` && t.classList.contains(`active`) && a();
        }));
}
function lc() {
    let e = window.location.pathname.split(`/`).pop() || `index.html`;
    document
        .querySelectorAll(`.sidebar-nav .nav-link:not(.has-submenu)`)
        .forEach((t) => {
            let n = t.getAttribute(`href`);
            if (
                !n ||
                n.startsWith(`#`) ||
                n.startsWith(`javascript:`) ||
                n !== e
            )
                return;
            t.classList.add(`active`);
            let r = t.closest(`.submenu`);
            if (!r) return;
            r.classList.add(`show`);
            let i = document.querySelector(`[data-bs-target="#${r.id}"]`);
            i &&
                (i.setAttribute(`aria-expanded`, `true`),
                i.classList.add(`active`));
        });
}
function uc() {
    (document
        .querySelectorAll(`[data-bs-toggle="tooltip"]`)
        .forEach((e) => new Ao(e)),
        document
            .querySelectorAll(`[data-bs-toggle="popover"]`)
            .forEach((e) => new Io(e)));
}
document.addEventListener(`DOMContentLoaded`, function () {
    (sc(), cc(), lc(), uc());
});
var dc = `modulepreload`,
    fc = function (e, t) {
        return new URL(e, t).href;
    },
    pc = {},
    mc = function (e) {
        return e.pathname.endsWith(`.css`);
    },
    hc = function (e, t, n) {
        if (t in e) return e[t];
        let r = n();
        if (!r) {
            e[t] = void 0;
            return;
        }
        let i = r.then(
            () => {
                e[t] = void 0;
            },
            (n) => {
                throw ((e[t] = void 0), n);
            },
        );
        return ((e[t] = i), i);
    },
    $ = function (e, t, n) {
        let r = Promise.resolve();
        if (t && t.length > 0) {
            let e,
                i = document.querySelector(`meta[property=csp-nonce]`),
                a = i?.nonce || i?.getAttribute(`nonce`);
            function o(e) {
                return Promise.all(
                    e.map((e) =>
                        Promise.resolve(e).then(
                            (e) => ({ status: `fulfilled`, value: e }),
                            (e) => ({ status: `rejected`, reason: e }),
                        ),
                    ),
                );
            }
            function s(e) {
                return import.meta.resolve
                    ? new URL(import.meta.resolve(e))
                    : new URL(e, import.meta.url);
            }
            r = o(
                t
                    .map((t) => {
                        t = fc(t, n);
                        let r = s(t),
                            i = mc(r);
                        return hc(pc, r.href, () => {
                            if (e === void 0) {
                                e = { all: new Set(), styles: new Set() };
                                let t = document.getElementsByTagName(`link`);
                                for (let n = t.length - 1; n >= 0; n--) {
                                    let r = t[n];
                                    (e.all.add(r.href),
                                        r.rel === `stylesheet` &&
                                            e.styles.add(r.href));
                                }
                            }
                            if ((i ? e.styles : e.all).has(r.href)) return;
                            let t = document.createElement(`link`);
                            if (
                                ((t.rel = i ? `stylesheet` : dc),
                                i || (t.as = `script`),
                                (t.crossOrigin = ``),
                                (t.href = r.href),
                                a && t.setAttribute(`nonce`, a),
                                document.head.appendChild(t),
                                i)
                            )
                                return new Promise((e, n) => {
                                    (t.addEventListener(`load`, e),
                                        t.addEventListener(`error`, () =>
                                            n(
                                                Error(
                                                    `Unable to preload CSS for ${r}`,
                                                ),
                                            ),
                                        ));
                                });
                        });
                    })
                    .filter((e) => e !== void 0),
            );
        }
        function i(e) {
            let t = new Event(`vite:preloadError`, { cancelable: !0 });
            if (((t.payload = e), window.dispatchEvent(t), !t.defaultPrevented))
                throw e;
        }
        return r.then((t) => {
            for (let e of t || []) e.status === `rejected` && i(e.reason);
            return e().catch(i);
        });
    },
    gc = {
        chart: async () =>
            (
                await $(
                    async () => {
                        let { Chart: e } = await import(
                            `./chart-runtime-BMJJQUfu.js`
                        ).then((e) => e.t);
                        return { Chart: e };
                    },
                    [],
                    import.meta.url,
                )
            ).Chart,
        dayjs: async () =>
            (
                await $(
                    async () => {
                        let { default: e } = await import(
                            `./dayjs.min-CRJ7Eo93.js`
                        ).then((e) => l(e.default, 1));
                        return { default: e };
                    },
                    [],
                    import.meta.url,
                )
            ).default,
        swiper: async () => {
            let [{ default: e }] = await Promise.all([
                $(() => import(`./swiper-Br0VWp9J.js`), [], import.meta.url),
                $(
                    () => Promise.resolve({}),
                    __vite__mapDeps([0]),
                    import.meta.url,
                ),
            ]);
            return e;
        },
        simplebar: async () => {
            let [{ default: e }] = await Promise.all([
                $(
                    () => import(`./dist-HMIkRGkA.js`),
                    __vite__mapDeps([1, 2]),
                    import.meta.url,
                ),
                $(
                    () => Promise.resolve({}),
                    __vite__mapDeps([3]),
                    import.meta.url,
                ),
            ]);
            return e;
        },
        tomselect: async () => {
            let [{ default: e }] = await Promise.all([
                $(
                    () => import(`./tom-select.complete-BeaEj0rx.js`),
                    [],
                    import.meta.url,
                ),
                $(
                    () => Promise.resolve({}),
                    __vite__mapDeps([4]),
                    import.meta.url,
                ),
            ]);
            return e;
        },
        countup: async () =>
            (
                await $(
                    async () => {
                        let { CountUp: e } = await import(
                            `./countUp.min-47X5_zN5.js`
                        );
                        return { CountUp: e };
                    },
                    [],
                    import.meta.url,
                )
            ).CountUp,
        aos: async () => {
            let [{ default: e }] = await Promise.all([
                $(
                    () =>
                        import(`./aos-LF1zNJ96.js`).then((e) =>
                            l(e.default, 1),
                        ),
                    [],
                    import.meta.url,
                ),
                $(
                    () => Promise.resolve({}),
                    __vite__mapDeps([5]),
                    import.meta.url,
                ),
            ]);
            return e;
        },
        fullcalendar: async () => {
            let [{ Calendar: e }, t, n, r] = await Promise.all([
                $(
                    () => import(`./fullcalendar-DwrQzLZE.js`),
                    __vite__mapDeps([6, 7, 8, 9, 10]),
                    import.meta.url,
                ),
                $(
                    () => import(`./daygrid-CNzjUd1T.js`),
                    __vite__mapDeps([11, 7, 8, 9, 12]),
                    import.meta.url,
                ),
                $(
                    () => import(`./list-D_5f_79Y.js`),
                    __vite__mapDeps([13, 7, 8]),
                    import.meta.url,
                ),
                $(
                    () => import(`./interaction-DoxopU6V.js`),
                    __vite__mapDeps([14, 8, 12, 10]),
                    import.meta.url,
                ),
                $(
                    () => Promise.resolve({}),
                    __vite__mapDeps([15]),
                    import.meta.url,
                ),
                $(
                    () => Promise.resolve({}),
                    __vite__mapDeps([16]),
                    import.meta.url,
                ),
            ]);
            return { Calendar: e, plugins: [t.default, n.default, r.default] };
        },
    },
    _c = new Map();
function vc(e) {
    let t = String(e).toLowerCase(),
        n = gc[t];
    return Object.hasOwn(gc, t)
        ? (_c.has(t) ||
              _c.set(
                  t,
                  n().catch((e) => {
                      throw (_c.delete(t), e);
                  }),
              ),
          _c.get(t))
        : Promise.reject(Error(`Unknown lazy library "${e}"`));
}
var yc = new WeakSet(),
    bc = [
        {
            selector: `.swiper`,
            lib: `swiper`,
            init: (e, t) =>
                t.forEach((t) => {
                    t.swiper ||
                        new e(t, {
                            slidesPerView: Number(t.dataset.slidesPerView) || 1,
                            spaceBetween: Number(t.dataset.spaceBetween) || 0,
                            loop: t.hasAttribute(`data-loop`),
                        });
                }),
        },
        {
            selector: `[data-simplebar]`,
            lib: `simplebar`,
            init: (e, t) =>
                t.forEach((t) => {
                    e.instances.has(t) || new e(t);
                }),
        },
        {
            selector: `.tom-select`,
            lib: `tomselect`,
            init: (e, t) =>
                t.forEach((t) => {
                    t.tomselect ||
                        new e(t, {
                            plugins: [`remove_button`],
                            persist: !1,
                            createOnBlur: !0,
                            create: !1,
                        });
                }),
        },
        {
            selector: `.countup`,
            lib: `countup`,
            init: (e, t) =>
                t.forEach((t) => {
                    let n = parseFloat(t.dataset.count);
                    if (Number.isNaN(n)) return;
                    if (
                        window.matchMedia(`(prefers-reduced-motion: reduce)`)
                            .matches
                    ) {
                        t.textContent = n.toLocaleString();
                        return;
                    }
                    let r = new e(t, n);
                    r.error || r.start();
                }),
        },
        {
            selector: `[data-aos]`,
            lib: `aos`,
            init: (e) =>
                e.init({
                    duration: 800,
                    once: !0,
                    disable: () =>
                        window.matchMedia(`(prefers-reduced-motion: reduce)`)
                            .matches,
                }),
        },
    ];
function xc(e = document) {
    bc.forEach(({ selector: t, lib: n, init: r }) => {
        let i = [...e.querySelectorAll(t)].filter((e) => !yc.has(e));
        i.length &&
            (i.forEach((e) => yc.add(e)),
            vc(n)
                .then((e) => r(e, i))
                .catch((e) => {
                    (i.forEach((e) => yc.delete(e)),
                        console.error(`Failed to load "${n}" for ${t}:`, e));
                }));
    });
}
((window.bootstrap = Ot),
    (window.layout = oc),
    (window.Kiaalap = { load: vc, initLazyLibraries: xc }),
    document.addEventListener(`DOMContentLoaded`, function () {
        xc();
    }));
export { s as n, l as r, o as t };
