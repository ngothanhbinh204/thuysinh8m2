!(function (e) {
  "function" == typeof define && define.amd
    ? define(["jquery"], e)
    : e(
        "object" == typeof exports
          ? require("jquery")
          : window.jQuery || window.Zepto
      );
})(function (d) {
  function e() {}
  function p(e, t) {
    g.ev.on(n + e + b, t);
  }
  function u(e, t, n, i) {
    var a = document.createElement("div");
    return (
      (a.className = "mfp-" + e),
      n && (a.innerHTML = n),
      i ? t && t.appendChild(a) : ((a = d(a)), t && a.appendTo(t)),
      a
    );
  }
  function f(e, t) {
    g.ev.triggerHandler(n + e, t),
      g.st.callbacks &&
        ((e = e.charAt(0).toLowerCase() + e.slice(1)),
        g.st.callbacks[e] &&
          g.st.callbacks[e].apply(g, d.isArray(t) ? t : [t]));
  }
  function m(e) {
    return (
      (e === t && g.currTemplate.closeBtn) ||
        ((g.currTemplate.closeBtn = d(
          g.st.closeMarkup.replace("%title%", g.st.tClose)
        )),
        (t = e)),
      g.currTemplate.closeBtn
    );
  }
  function o() {
    d.magnificPopup.instance ||
      ((g = new e()).init(), (d.magnificPopup.instance = g));
  }
  var g,
    i,
    h,
    a,
    v,
    t,
    l = "Close",
    c = "BeforeClose",
    _ = "MarkupParse",
    y = "Open",
    s = "Change",
    n = "mfp",
    b = "." + n,
    C = "mfp-ready",
    r = "mfp-removing",
    w = "mfp-prevent-close",
    x = !!window.jQuery,
    I = d(window);
  (e.prototype = {
    constructor: e,
    init: function () {
      var e = navigator.appVersion;
      (g.isLowIE = g.isIE8 = document.all && !document.addEventListener),
        (g.isAndroid = /android/gi.test(e)),
        (g.isIOS = /iphone|ipad|ipod/gi.test(e)),
        (g.supportsTransition = (function () {
          var e = document.createElement("p").style,
            t = ["ms", "O", "Moz", "Webkit"];
          if (void 0 !== e.transition) return !0;
          for (; t.length; ) if (t.pop() + "Transition" in e) return !0;
          return !1;
        })()),
        (g.probablyMobile =
          g.isAndroid ||
          g.isIOS ||
          /(Opera Mini)|Kindle|webOS|BlackBerry|(Opera Mobi)|(Windows Phone)|IEMobile/i.test(
            navigator.userAgent
          )),
        (h = d(document)),
        (g.popupsCache = {});
    },
    open: function (e) {
      var t;
      if (!1 === e.isObj) {
        (g.items = e.items.toArray()), (g.index = 0);
        var n,
          i = e.items;
        for (t = 0; t < i.length; t++)
          if (((n = i[t]).parsed && (n = n.el[0]), n === e.el[0])) {
            g.index = t;
            break;
          }
      } else
        (g.items = d.isArray(e.items) ? e.items : [e.items]),
          (g.index = e.index || 0);
      if (!g.isOpen) {
        (g.types = []),
          (v = ""),
          e.mainEl && e.mainEl.length ? (g.ev = e.mainEl.eq(0)) : (g.ev = h),
          e.key
            ? (g.popupsCache[e.key] || (g.popupsCache[e.key] = {}),
              (g.currTemplate = g.popupsCache[e.key]))
            : (g.currTemplate = {}),
          (g.st = d.extend(!0, {}, d.magnificPopup.defaults, e)),
          (g.fixedContentPos =
            "auto" === g.st.fixedContentPos
              ? !g.probablyMobile
              : g.st.fixedContentPos),
          g.st.modal &&
            ((g.st.closeOnContentClick = !1),
            (g.st.closeOnBgClick = !1),
            (g.st.showCloseBtn = !1),
            (g.st.enableEscapeKey = !1)),
          g.bgOverlay ||
            ((g.bgOverlay = u("bg").on("click" + b, function () {
              g.close();
            })),
            (g.wrap = u("wrap")
              .attr("tabindex", -1)
              .on("click" + b, function (e) {
                g._checkIfClose(e.target) && g.close();
              })),
            (g.container = u("container", g.wrap))),
          (g.contentContainer = u("content")),
          g.st.preloader &&
            (g.preloader = u("preloader", g.container, g.st.tLoading));
        var a = d.magnificPopup.modules;
        for (t = 0; t < a.length; t++) {
          var o = a[t];
          (o = o.charAt(0).toUpperCase() + o.slice(1)), g["init" + o].call(g);
        }
        f("BeforeOpen"),
          g.st.showCloseBtn &&
            (g.st.closeBtnInside
              ? (p(_, function (e, t, n, i) {
                  n.close_replaceWith = m(i.type);
                }),
                (v += " mfp-close-btn-in"))
              : g.wrap.append(m())),
          g.st.alignTop && (v += " mfp-align-top"),
          g.fixedContentPos
            ? g.wrap.css({
                overflow: g.st.overflowY,
                overflowX: "hidden",
                overflowY: g.st.overflowY,
              })
            : g.wrap.css({
                top: I.scrollTop(),
                position: "absolute",
              }),
          (!1 !== g.st.fixedBgPos &&
            ("auto" !== g.st.fixedBgPos || g.fixedContentPos)) ||
            g.bgOverlay.css({
              height: h.height(),
              position: "absolute",
            }),
          g.st.enableEscapeKey &&
            h.on("keyup" + b, function (e) {
              27 === e.keyCode && g.close();
            }),
          I.on("resize" + b, function () {
            g.updateSize();
          }),
          g.st.closeOnContentClick || (v += " mfp-auto-cursor"),
          v && g.wrap.addClass(v);
        var s = (g.wH = I.height()),
          r = {};
        if (g.fixedContentPos && g._hasScrollBar(s)) {
          var l = g._getScrollbarSize();
          l && (r.marginRight = l);
        }
        g.fixedContentPos &&
          (g.isIE7
            ? d("body, html").css("overflow", "hidden")
            : (r.overflow = "hidden"));
        var c = g.st.mainClass;
        return (
          g.isIE7 && (c += " mfp-ie7"),
          c && g._addClassToMFP(c),
          g.updateItemHTML(),
          f("BuildControls"),
          d("html").css(r),
          g.bgOverlay.add(g.wrap).prependTo(g.st.prependTo || d(document.body)),
          (g._lastFocusedEl = document.activeElement),
          setTimeout(function () {
            g.content
              ? (g._addClassToMFP(C), g._setFocus())
              : g.bgOverlay.addClass(C),
              h.on("focusin" + b, g._onFocusIn);
          }, 16),
          (g.isOpen = !0),
          g.updateSize(s),
          f(y),
          e
        );
      }
      g.updateItemHTML();
    },
    close: function () {
      g.isOpen &&
        (f(c),
        (g.isOpen = !1),
        g.st.removalDelay && !g.isLowIE && g.supportsTransition
          ? (g._addClassToMFP(r),
            setTimeout(function () {
              g._close();
            }, g.st.removalDelay))
          : g._close());
    },
    _close: function () {
      f(l);
      var e = r + " " + C + " ";
      if (
        (g.bgOverlay.detach(),
        g.wrap.detach(),
        g.container.empty(),
        g.st.mainClass && (e += g.st.mainClass + " "),
        g._removeClassFromMFP(e),
        g.fixedContentPos)
      ) {
        var t = {
          marginRight: "",
        };
        g.isIE7 ? d("body, html").css("overflow", "") : (t.overflow = ""),
          d("html").css(t);
      }
      h.off("keyup.mfp focusin" + b),
        g.ev.off(b),
        g.wrap.attr("class", "mfp-wrap").removeAttr("style"),
        g.bgOverlay.attr("class", "mfp-bg"),
        g.container.attr("class", "mfp-container"),
        !g.st.showCloseBtn ||
          (g.st.closeBtnInside && !0 !== g.currTemplate[g.currItem.type]) ||
          (g.currTemplate.closeBtn && g.currTemplate.closeBtn.detach()),
        g.st.autoFocusLast && g._lastFocusedEl && d(g._lastFocusedEl).focus(),
        (g.currItem = null),
        (g.content = null),
        (g.currTemplate = null),
        (g.prevHeight = 0),
        f("AfterClose");
    },
    updateSize: function (e) {
      if (g.isIOS) {
        var t = document.documentElement.clientWidth / window.innerWidth,
          n = window.innerHeight * t;
        g.wrap.css("height", n), (g.wH = n);
      } else g.wH = e || I.height();
      g.fixedContentPos || g.wrap.css("height", g.wH), f("Resize");
    },
    updateItemHTML: function () {
      var e = g.items[g.index];
      g.contentContainer.detach(),
        g.content && g.content.detach(),
        e.parsed || (e = g.parseEl(g.index));
      var t = e.type;
      if (
        (f("BeforeChange", [g.currItem ? g.currItem.type : "", t]),
        (g.currItem = e),
        !g.currTemplate[t])
      ) {
        var n = !!g.st[t] && g.st[t].markup;
        f("FirstMarkupParse", n), (g.currTemplate[t] = !n || d(n));
      }
      a && a !== e.type && g.container.removeClass("mfp-" + a + "-holder");
      var i = g["get" + t.charAt(0).toUpperCase() + t.slice(1)](
        e,
        g.currTemplate[t]
      );
      g.appendContent(i, t),
        (e.preloaded = !0),
        f(s, e),
        (a = e.type),
        g.container.prepend(g.contentContainer),
        f("AfterChange");
    },
    appendContent: function (e, t) {
      (g.content = e)
        ? g.st.showCloseBtn && g.st.closeBtnInside && !0 === g.currTemplate[t]
          ? g.content.find(".mfp-close").length || g.content.append(m())
          : (g.content = e)
        : (g.content = ""),
        f("BeforeAppend"),
        g.container.addClass("mfp-" + t + "-holder"),
        g.contentContainer.append(g.content);
    },
    parseEl: function (e) {
      var t,
        n = g.items[e];
      if (
        (n = n.tagName
          ? {
              el: d(n),
            }
          : ((t = n.type),
            {
              data: n,
              src: n.src,
            })).el
      ) {
        for (var i = g.types, a = 0; a < i.length; a++)
          if (n.el.hasClass("mfp-" + i[a])) {
            t = i[a];
            break;
          }
        (n.src = n.el.attr("data-mfp-src")),
          n.src || (n.src = n.el.attr("href"));
      }
      return (
        (n.type = t || g.st.type || "inline"),
        (n.index = e),
        (n.parsed = !0),
        (g.items[e] = n),
        f("ElementParse", n),
        g.items[e]
      );
    },
    addGroup: function (t, n) {
      function e(e) {
        (e.mfpEl = this), g._openClick(e, t, n);
      }
      var i = "click.magnificPopup";
      ((n = n || {}).mainEl = t),
        n.items
          ? ((n.isObj = !0), t.off(i).on(i, e))
          : ((n.isObj = !1),
            n.delegate
              ? t.off(i).on(i, n.delegate, e)
              : (n.items = t).off(i).on(i, e));
    },
    _openClick: function (e, t, n) {
      if (
        (void 0 !== n.midClick
          ? n.midClick
          : d.magnificPopup.defaults.midClick) ||
        !(2 === e.which || e.ctrlKey || e.metaKey || e.altKey || e.shiftKey)
      ) {
        var i =
          void 0 !== n.disableOn
            ? n.disableOn
            : d.magnificPopup.defaults.disableOn;
        if (i)
          if (d.isFunction(i)) {
            if (!i.call(g)) return !0;
          } else if (I.width() < i) return !0;
        e.type && (e.preventDefault(), g.isOpen && e.stopPropagation()),
          (n.el = d(e.mfpEl)),
          n.delegate && (n.items = t.find(n.delegate)),
          g.open(n);
      }
    },
    updateStatus: function (e, t) {
      if (g.preloader) {
        i !== e && g.container.removeClass("mfp-s-" + i),
          t || "loading" !== e || (t = g.st.tLoading);
        var n = {
          status: e,
          text: t,
        };
        f("UpdateStatus", n),
          (e = n.status),
          (t = n.text),
          g.preloader.html(t),
          g.preloader.find("a").on("click", function (e) {
            e.stopImmediatePropagation();
          }),
          g.container.addClass("mfp-s-" + e),
          (i = e);
      }
    },
    _checkIfClose: function (e) {
      if (!d(e).hasClass(w)) {
        var t = g.st.closeOnContentClick,
          n = g.st.closeOnBgClick;
        if (t && n) return !0;
        if (
          !g.content ||
          d(e).hasClass("mfp-close") ||
          (g.preloader && e === g.preloader[0])
        )
          return !0;
        if (e === g.content[0] || d.contains(g.content[0], e)) {
          if (t) return !0;
        } else if (n && d.contains(document, e)) return !0;
        return !1;
      }
    },
    _addClassToMFP: function (e) {
      g.bgOverlay.addClass(e), g.wrap.addClass(e);
    },
    _removeClassFromMFP: function (e) {
      this.bgOverlay.removeClass(e), g.wrap.removeClass(e);
    },
    _hasScrollBar: function (e) {
      return (
        (g.isIE7 ? h.height() : document.body.scrollHeight) > (e || I.height())
      );
    },
    _setFocus: function () {
      (g.st.focus ? g.content.find(g.st.focus).eq(0) : g.wrap).focus();
    },
    _onFocusIn: function (e) {
      return e.target === g.wrap[0] || d.contains(g.wrap[0], e.target)
        ? void 0
        : (g._setFocus(), !1);
    },
    _parseMarkup: function (a, e, t) {
      var o;
      t.data && (e = d.extend(t.data, e)),
        f(_, [a, e, t]),
        d.each(e, function (e, t) {
          if (void 0 === t || !1 === t) return !0;
          if (1 < (o = e.split("_")).length) {
            var n = a.find(b + "-" + o[0]);
            if (0 < n.length) {
              var i = o[1];
              "replaceWith" === i
                ? n[0] !== t[0] && n.replaceWith(t)
                : "img" === i
                ? n.is("img")
                  ? n.attr("src", t)
                  : n.replaceWith(
                      d("<img>").attr("src", t).attr("class", n.attr("class"))
                    )
                : n.attr(o[1], t);
            }
          } else a.find(b + "-" + e).html(t);
        });
    },
    _getScrollbarSize: function () {
      if (void 0 === g.scrollbarSize) {
        var e = document.createElement("div");
        (e.style.cssText =
          "width: 99px; height: 99px; overflow: scroll; position: absolute; top: -9999px;"),
          document.body.appendChild(e),
          (g.scrollbarSize = e.offsetWidth - e.clientWidth),
          document.body.removeChild(e);
      }
      return g.scrollbarSize;
    },
  }),
    (d.magnificPopup = {
      instance: null,
      proto: e.prototype,
      modules: [],
      open: function (e, t) {
        return (
          o(),
          ((e = e ? d.extend(!0, {}, e) : {}).isObj = !0),
          (e.index = t || 0),
          this.instance.open(e)
        );
      },
      close: function () {
        return d.magnificPopup.instance && d.magnificPopup.instance.close();
      },
      registerModule: function (e, t) {
        t.options && (d.magnificPopup.defaults[e] = t.options),
          d.extend(this.proto, t.proto),
          this.modules.push(e);
      },
      defaults: {
        disableOn: 0,
        key: null,
        midClick: !1,
        mainClass: "",
        preloader: !0,
        focus: "",
        closeOnContentClick: !1,
        closeOnBgClick: !0,
        closeBtnInside: !0,
        showCloseBtn: !0,
        enableEscapeKey: !0,
        modal: !1,
        alignTop: !1,
        removalDelay: 0,
        prependTo: null,
        fixedContentPos: "auto",
        fixedBgPos: "auto",
        overflowY: "auto",
        closeMarkup:
          '<button title="%title%" type="button" class="mfp-close">&#215;</button>',
        tClose: "Close (Esc)",
        tLoading: "Loading...",
        autoFocusLast: !0,
      },
    }),
    (d.fn.magnificPopup = function (e) {
      o();
      var t = d(this);
      if ("string" == typeof e)
        if ("open" === e) {
          var n,
            i = x ? t.data("magnificPopup") : t[0].magnificPopup,
            a = parseInt(arguments[1], 10) || 0;
          (n = i.items
            ? i.items[a]
            : ((n = t), i.delegate && (n = n.find(i.delegate)), n.eq(a))),
            g._openClick(
              {
                mfpEl: n,
              },
              t,
              i
            );
        } else
          g.isOpen && g[e].apply(g, Array.prototype.slice.call(arguments, 1));
      else
        (e = d.extend(!0, {}, e)),
          x ? t.data("magnificPopup", e) : (t[0].magnificPopup = e),
          g.addGroup(t, e);
      return t;
    });
  function k() {
    O && (S.after(O.addClass(T)).detach(), (O = null));
  }
  var T,
    S,
    O,
    P = "inline";
  d.magnificPopup.registerModule(P, {
    options: {
      hiddenClass: "hide",
      markup: "",
      tNotFound: "Content not found",
    },
    proto: {
      initInline: function () {
        g.types.push(P),
          p(l + "." + P, function () {
            k();
          });
      },
      getInline: function (e, t) {
        if ((k(), e.src)) {
          var n = g.st.inline,
            i = d(e.src);
          if (i.length) {
            var a = i[0].parentNode;
            a &&
              a.tagName &&
              (S || ((T = n.hiddenClass), (S = u(T)), (T = "mfp-" + T)),
              (O = i.after(S).detach().removeClass(T))),
              g.updateStatus("ready");
          } else g.updateStatus("error", n.tNotFound), (i = d("<div>"));
          return (e.inlineElement = i);
        }
        return g.updateStatus("ready"), g._parseMarkup(t, {}, e), t;
      },
    },
  });
  function E() {
    M && d(document.body).removeClass(M);
  }
  function z() {
    E(), g.req && g.req.abort();
  }
  var M,
    j = "ajax";
  d.magnificPopup.registerModule(j, {
    options: {
      settings: null,
      cursor: "mfp-ajax-cur",
      tError: '<a href="%url%">The content</a> could not be loaded.',
    },
    proto: {
      initAjax: function () {
        g.types.push(j),
          (M = g.st.ajax.cursor),
          p(l + "." + j, z),
          p("BeforeChange." + j, z);
      },
      getAjax: function (a) {
        M && d(document.body).addClass(M), g.updateStatus("loading");
        var e = d.extend(
          {
            url: a.src,
            success: function (e, t, n) {
              var i = {
                data: e,
                xhr: n,
              };
              f("ParseAjax", i),
                g.appendContent(d(i.data), j),
                (a.finished = !0),
                E(),
                g._setFocus(),
                setTimeout(function () {
                  g.wrap.addClass(C);
                }, 16),
                g.updateStatus("ready"),
                f("AjaxContentAdded");
            },
            error: function () {
              E(),
                (a.finished = a.loadError = !0),
                g.updateStatus(
                  "error",
                  g.st.ajax.tError.replace("%url%", a.src)
                );
            },
          },
          g.st.ajax.settings
        );
        return (g.req = d.ajax(e)), "";
      },
    },
  });
  var B;
  d.magnificPopup.registerModule("image", {
    options: {
      markup:
        '<div class="mfp-figure"><div class="mfp-close"></div><figure><div class="mfp-img"></div><figcaption><div class="mfp-bottom-bar"><div class="mfp-title"></div><div class="mfp-counter"></div></div></figcaption></figure></div>',
      cursor: "mfp-zoom-out-cur",
      titleSrc: "title",
      verticalFit: !0,
      tError: '<a href="%url%">The image</a> could not be loaded.',
    },
    proto: {
      initImage: function () {
        var e = g.st.image,
          t = ".image";
        g.types.push("image"),
          p(y + t, function () {
            "image" === g.currItem.type &&
              e.cursor &&
              d(document.body).addClass(e.cursor);
          }),
          p(l + t, function () {
            e.cursor && d(document.body).removeClass(e.cursor),
              I.off("resize" + b);
          }),
          p("Resize" + t, g.resizeImage),
          g.isLowIE && p("AfterChange", g.resizeImage);
      },
      resizeImage: function () {
        var e = g.currItem;
        if (e && e.img && g.st.image.verticalFit) {
          var t = 0;
          g.isLowIE &&
            (t =
              parseInt(e.img.css("padding-top"), 10) +
              parseInt(e.img.css("padding-bottom"), 10)),
            e.img.css("max-height", g.wH - t);
        }
      },
      _onImageHasSize: function (e) {
        e.img &&
          ((e.hasSize = !0),
          B && clearInterval(B),
          (e.isCheckingImgSize = !1),
          f("ImageHasSize", e),
          e.imgHidden &&
            (g.content && g.content.removeClass("mfp-loading"),
            (e.imgHidden = !1)));
      },
      findImageSize: function (t) {
        var n = 0,
          i = t.img[0],
          a = function (e) {
            B && clearInterval(B),
              (B = setInterval(function () {
                return 0 < i.naturalWidth
                  ? void g._onImageHasSize(t)
                  : (200 < n && clearInterval(B),
                    void (3 === ++n
                      ? a(10)
                      : 40 === n
                      ? a(50)
                      : 100 === n && a(500)));
              }, e));
          };
        a(1);
      },
      getImage: function (e, t) {
        var n = 0,
          i = function () {
            e &&
              (e.img[0].complete
                ? (e.img.off(".mfploader"),
                  e === g.currItem &&
                    (g._onImageHasSize(e), g.updateStatus("ready")),
                  (e.hasSize = !0),
                  (e.loaded = !0),
                  f("ImageLoadComplete"))
                : ++n < 200
                ? setTimeout(i, 100)
                : a());
          },
          a = function () {
            e &&
              (e.img.off(".mfploader"),
              e === g.currItem &&
                (g._onImageHasSize(e),
                g.updateStatus("error", o.tError.replace("%url%", e.src))),
              (e.hasSize = !0),
              (e.loaded = !0),
              (e.loadError = !0));
          },
          o = g.st.image,
          s = t.find(".mfp-img");
        if (s.length) {
          var r = document.createElement("img");
          (r.className = "mfp-img"),
            e.el &&
              e.el.find("img").length &&
              (r.alt = e.el.find("img").attr("alt")),
            (e.img = d(r).on("load.mfploader", i).on("error.mfploader", a)),
            (r.src = e.src),
            s.is("img") && (e.img = e.img.clone()),
            0 < (r = e.img[0]).naturalWidth
              ? (e.hasSize = !0)
              : r.width || (e.hasSize = !1);
        }
        return (
          g._parseMarkup(
            t,
            {
              title: (function (e) {
                if (e.data && void 0 !== e.data.title) return e.data.title;
                var t = g.st.image.titleSrc;
                if (t) {
                  if (d.isFunction(t)) return t.call(g, e);
                  if (e.el) return e.el.attr(t) || "";
                }
                return "";
              })(e),
              img_replaceWith: e.img,
            },
            e
          ),
          g.resizeImage(),
          e.hasSize
            ? (B && clearInterval(B),
              e.loadError
                ? (t.addClass("mfp-loading"),
                  g.updateStatus("error", o.tError.replace("%url%", e.src)))
                : (t.removeClass("mfp-loading"), g.updateStatus("ready")))
            : (g.updateStatus("loading"),
              (e.loading = !0),
              e.hasSize ||
                ((e.imgHidden = !0),
                t.addClass("mfp-loading"),
                g.findImageSize(e))),
          t
        );
      },
    },
  });
  var L;
  d.magnificPopup.registerModule("zoom", {
    options: {
      enabled: !1,
      easing: "ease-in-out",
      duration: 300,
      opener: function (e) {
        return e.is("img") ? e : e.find("img");
      },
    },
    proto: {
      initZoom: function () {
        var e,
          o = g.st.zoom,
          t = ".zoom";
        if (o.enabled && g.supportsTransition) {
          function n(e) {
            var t = e
                .clone()
                .removeAttr("style")
                .removeAttr("class")
                .addClass("mfp-animated-image"),
              n = "all " + o.duration / 1e3 + "s " + o.easing,
              i = {
                position: "fixed",
                zIndex: 9999,
                left: 0,
                top: 0,
                "-webkit-backface-visibility": "hidden",
              },
              a = "transition";
            return (
              (i["-webkit-" + a] = i["-moz-" + a] = i["-o-" + a] = i[a] = n),
              t.css(i),
              t
            );
          }
          function i() {
            g.content.css("visibility", "visible");
          }
          var a,
            s,
            r = o.duration;
          p("BuildControls" + t, function () {
            if (g._allowZoom()) {
              if (
                (clearTimeout(a),
                g.content.css("visibility", "hidden"),
                !(e = g._getItemToZoom()))
              )
                return void i();
              (s = n(e)).css(g._getOffset()),
                g.wrap.append(s),
                (a = setTimeout(function () {
                  s.css(g._getOffset(!0)),
                    (a = setTimeout(function () {
                      i(),
                        setTimeout(function () {
                          s.remove(), (e = s = null), f("ZoomAnimationEnded");
                        }, 16);
                    }, r));
                }, 16));
            }
          }),
            p(c + t, function () {
              if (g._allowZoom()) {
                if ((clearTimeout(a), (g.st.removalDelay = r), !e)) {
                  if (!(e = g._getItemToZoom())) return;
                  s = n(e);
                }
                s.css(g._getOffset(!0)),
                  g.wrap.append(s),
                  g.content.css("visibility", "hidden"),
                  setTimeout(function () {
                    s.css(g._getOffset());
                  }, 16);
              }
            }),
            p(l + t, function () {
              g._allowZoom() && (i(), s && s.remove(), (e = null));
            });
        }
      },
      _allowZoom: function () {
        return "image" === g.currItem.type;
      },
      _getItemToZoom: function () {
        return !!g.currItem.hasSize && g.currItem.img;
      },
      _getOffset: function (e) {
        var t,
          n = (t = e
            ? g.currItem.img
            : g.st.zoom.opener(g.currItem.el || g.currItem)).offset(),
          i = parseInt(t.css("padding-top"), 10),
          a = parseInt(t.css("padding-bottom"), 10);
        n.top -= d(window).scrollTop() - i;
        var o = {
          width: t.width(),
          height: (x ? t.innerHeight() : t[0].offsetHeight) - a - i,
        };
        return (
          void 0 === L &&
            (L = void 0 !== document.createElement("p").style.MozTransform),
          L
            ? (o["-moz-transform"] = o.transform =
                "translate(" + n.left + "px," + n.top + "px)")
            : ((o.left = n.left), (o.top = n.top)),
          o
        );
      },
    },
  });
  function H(e) {
    if (g.currTemplate[A]) {
      var t = g.currTemplate[A].find("iframe");
      t.length &&
        (e || (t[0].src = "//about:blank"),
        g.isIE8 && t.css("display", e ? "block" : "none"));
    }
  }
  var A = "iframe";
  d.magnificPopup.registerModule(A, {
    options: {
      markup:
        '<div class="mfp-iframe-scaler"><div class="mfp-close"></div><iframe class="mfp-iframe" src="//about:blank" frameborder="0" allowfullscreen></iframe></div>',
      srcAction: "iframe_src",
      patterns: {
        youtube: {
          index: "youtube.com",
          id: "v=",
          src: "//www.youtube.com/embed/%id%?autoplay=1",
        },
        vimeo: {
          index: "vimeo.com/",
          id: "/",
          src: "//player.vimeo.com/video/%id%?autoplay=1",
        },
        gmaps: {
          index: "//maps.google.",
          src: "%id%&output=embed",
        },
      },
    },
    proto: {
      initIframe: function () {
        g.types.push(A),
          p("BeforeChange", function (e, t, n) {
            t !== n && (t === A ? H() : n === A && H(!0));
          }),
          p(l + "." + A, function () {
            H();
          });
      },
      getIframe: function (e, t) {
        var n = e.src,
          i = g.st.iframe;
        d.each(i.patterns, function () {
          return -1 < n.indexOf(this.index)
            ? (this.id &&
                (n =
                  "string" == typeof this.id
                    ? n.substr(
                        n.lastIndexOf(this.id) + this.id.length,
                        n.length
                      )
                    : this.id.call(this, n)),
              (n = this.src.replace("%id%", n)),
              !1)
            : void 0;
        });
        var a = {};
        return (
          i.srcAction && (a[i.srcAction] = n),
          g._parseMarkup(t, a, e),
          g.updateStatus("ready"),
          t
        );
      },
    },
  });
  function F(e) {
    var t = g.items.length;
    return t - 1 < e ? e - t : e < 0 ? t + e : e;
  }
  function q(e, t, n) {
    return e.replace(/%curr%/gi, t + 1).replace(/%total%/gi, n);
  }
  d.magnificPopup.registerModule("gallery", {
    options: {
      enabled: !1,
      arrowMarkup:
        '<button title="%title%" type="button" class="mfp-arrow mfp-arrow-%dir%"></button>',
      preload: [0, 2],
      navigateByImgClick: !0,
      arrows: !0,
      tPrev: "Previous (Left arrow key)",
      tNext: "Next (Right arrow key)",
      tCounter: "%curr% of %total%",
    },
    proto: {
      initGallery: function () {
        var o = g.st.gallery,
          e = ".mfp-gallery";
        return (
          (g.direction = !0),
          !(!o || !o.enabled) &&
            ((v += " mfp-gallery"),
            p(y + e, function () {
              o.navigateByImgClick &&
                g.wrap.on("click" + e, ".mfp-img", function () {
                  return 1 < g.items.length ? (g.next(), !1) : void 0;
                }),
                h.on("keydown" + e, function (e) {
                  37 === e.keyCode ? g.prev() : 39 === e.keyCode && g.next();
                });
            }),
            p("UpdateStatus" + e, function (e, t) {
              t.text && (t.text = q(t.text, g.currItem.index, g.items.length));
            }),
            p(_ + e, function (e, t, n, i) {
              var a = g.items.length;
              n.counter = 1 < a ? q(o.tCounter, i.index, a) : "";
            }),
            p("BuildControls" + e, function () {
              if (1 < g.items.length && o.arrows && !g.arrowLeft) {
                var e = o.arrowMarkup,
                  t = (g.arrowLeft = d(
                    e.replace(/%title%/gi, o.tPrev).replace(/%dir%/gi, "left")
                  ).addClass(w)),
                  n = (g.arrowRight = d(
                    e.replace(/%title%/gi, o.tNext).replace(/%dir%/gi, "right")
                  ).addClass(w));
                t.click(function () {
                  g.prev();
                }),
                  n.click(function () {
                    g.next();
                  }),
                  g.container.append(t.add(n));
              }
            }),
            p(s + e, function () {
              g._preloadTimeout && clearTimeout(g._preloadTimeout),
                (g._preloadTimeout = setTimeout(function () {
                  g.preloadNearbyImages(), (g._preloadTimeout = null);
                }, 16));
            }),
            void p(l + e, function () {
              h.off(e),
                g.wrap.off("click" + e),
                (g.arrowRight = g.arrowLeft = null);
            }))
        );
      },
      next: function () {
        (g.direction = !0), (g.index = F(g.index + 1)), g.updateItemHTML();
      },
      prev: function () {
        (g.direction = !1), (g.index = F(g.index - 1)), g.updateItemHTML();
      },
      goTo: function (e) {
        (g.direction = e >= g.index), (g.index = e), g.updateItemHTML();
      },
      preloadNearbyImages: function () {
        var e,
          t = g.st.gallery.preload,
          n = Math.min(t[0], g.items.length),
          i = Math.min(t[1], g.items.length);
        for (e = 1; e <= (g.direction ? i : n); e++)
          g._preloadItem(g.index + e);
        for (e = 1; e <= (g.direction ? n : i); e++)
          g._preloadItem(g.index - e);
      },
      _preloadItem: function (e) {
        if (((e = F(e)), !g.items[e].preloaded)) {
          var t = g.items[e];
          t.parsed || (t = g.parseEl(e)),
            f("LazyLoad", t),
            "image" === t.type &&
              (t.img = d('<img class="mfp-img" />')
                .on("load.mfploader", function () {
                  t.hasSize = !0;
                })
                .on("error.mfploader", function () {
                  (t.hasSize = !0), (t.loadError = !0), f("LazyLoadError", t);
                })
                .attr("src", t.src)),
            (t.preloaded = !0);
        }
      },
    },
  });
  var N = "retina";
  d.magnificPopup.registerModule(N, {
    options: {
      replaceSrc: function (e) {
        return e.src.replace(/\.\w+$/, function (e) {
          return "@2x" + e;
        });
      },
      ratio: 1,
    },
    proto: {
      initRetina: function () {
        if (1 < window.devicePixelRatio) {
          var n = g.st.retina,
            i = n.ratio;
          1 < (i = isNaN(i) ? i() : i) &&
            (p("ImageHasSize." + N, function (e, t) {
              t.img.css({
                "max-width": t.img[0].naturalWidth / i,
                width: "100%",
              });
            }),
            p("ElementParse." + N, function (e, t) {
              t.src = n.replaceSrc(t, i);
            }));
        }
      },
    },
  }),
    o();
}),
  (function (d) {
    d(document).ready(function () {
      var i = {
          formatNoMatches: vncheckout_array.formatNoMatches,
        },
        a = (loading_shipping = !1),
        o = d("#billing_city_field"),
        s = d("#billing_address_2_field"),
        r = d("#shipping_city_field"),
        l = d("#shipping_address_2_field");
      d("#billing_state").select2(i),
        d("#billing_city").select2(i),
        d("#billing_address_2").select2(i),
        d("body #billing_state").on(
          "select2:select select2-selecting",
          function (e) {
            d("#billing_city option").val("");
            console.log(e);
            var t = e.val;
            (t = t || d("#billing_state option:selected").val()) &&
              !a &&
              ((a = !0),
              d.ajax({
                type: "post",
                dataType: "json",
                url: vncheckout_array.admin_ajax,
                data: {
                  action: "load_diagioihanhchinh",
                  matp: t,
                },
                context: this,
                beforeSend: function () {
                  o.addClass("devvn_loading"), s.addClass("devvn_loading");
                },
                success: function (e) {
                  if (
                    ((a = !1),
                    d("#billing_city,#billing_address_2").html("").select2(),
                    e.success)
                  ) {
                    var t = e.data,
                      n = new Option("", "");
                    d("#billing_city").append(n),
                      d.each(t, function (e, t) {
                        var n = new Option(t.name, t.maqh);
                        d("#billing_city").append(n);
                      });
                  }
                  o.removeClass("devvn_loading"),
                    s.removeClass("devvn_loading");
                },
              }));
          }
        ),
        0 < d("#billing_address_2").length &&
          d("#billing_city").on(
            "select2:select select2-selecting",
            function (e) {
              var t = e.val;
              (t = t || d("#billing_city option:selected").val()) &&
                d.ajax({
                  type: "post",
                  dataType: "json",
                  url: vncheckout_array.admin_ajax,
                  data: {
                    action: "load_diagioihanhchinh",
                    maqh: t,
                  },
                  context: this,
                  beforeSend: function () {
                    s.addClass("devvn_loading");
                  },
                  success: function (e) {
                    if (
                      (d("#billing_address_2").html("").select2(i), e.success)
                    ) {
                      var t = e.data,
                        n = new Option("", "");
                      d("#billing_address_2").append(n),
                        d.each(t, function (e, t) {
                          var n = new Option(t.name, t.xaid);
                          d("#billing_address_2").append(n);
                        });
                    }
                    s.removeClass("devvn_loading");
                  },
                });
            }
          ),
        d("#shipping_state").select2(i),
        d("#shipping_city").select2(i),
        d("#shipping_address_2").select2(i),
        d("body #shipping_state").on(
          "select2:select select2-selecting",
          function (e) {
            d("#shipping_city option").val("");
            var t = e.val;
            (t = t || d("#shipping_state option:selected").val()) &&
              !loading_shipping &&
              ((loading_shipping = !0),
              d.ajax({
                type: "post",
                dataType: "json",
                url: vncheckout_array.admin_ajax,
                data: {
                  action: "load_diagioihanhchinh",
                  matp: t,
                },
                context: this,
                beforeSend: function () {
                  r.addClass("devvn_loading"), l.addClass("devvn_loading");
                },
                success: function (e) {
                  if (
                    ((loading_shipping = !1),
                    d("#shipping_city,#shipping_address_2").html("").select2(),
                    e.success)
                  ) {
                    var t = e.data,
                      n = new Option("", "");
                    d("#shipping_city").append(n),
                      d.each(t, function (e, t) {
                        var n = new Option(t.name, t.maqh);
                        d("#shipping_city").append(n);
                      });
                  }
                  r.removeClass("devvn_loading"),
                    l.removeClass("devvn_loading");
                },
              }));
          }
        ),
        0 < d("#shipping_address_2").length &&
          d("#shipping_city").on(
            "select2:select select2-selecting",
            function (e) {
              var t = e.val;
              (t = t || d("#shipping_city option:selected").val()) &&
                d.ajax({
                  type: "post",
                  dataType: "json",
                  url: vncheckout_array.admin_ajax,
                  data: {
                    action: "load_diagioihanhchinh",
                    maqh: t,
                  },
                  context: this,
                  beforeSend: function () {
                    l.addClass("devvn_loading");
                  },
                  success: function (e) {
                    if (
                      (d("#shipping_address_2").html("").select2(i), e.success)
                    ) {
                      var t = e.data,
                        n = new Option("", "");
                      d("#shipping_address_2").append(n),
                        d.each(t, function (e, t) {
                          var n = new Option(t.name, t.xaid);
                          d("#shipping_address_2").append(n);
                        });
                    }
                    l.removeClass("devvn_loading");
                  },
                });
            }
          ),
        0 < d("#calc_shipping_city_field").length &&
          d(document.body).bind(
            "country_to_state_changed updated_wc_div",
            function () {
              var i = d("#calc_shipping_city_field #calc_shipping_city");
              i.val(), d("#calc_shipping_state").val();
              i.select2();
              function e(e) {
                e &&
                  !a &&
                  d.ajax({
                    type: "post",
                    dataType: "json",
                    url: vncheckout_array.admin_ajax,
                    data: {
                      action: "load_diagioihanhchinh",
                      matp: e,
                    },
                    context: this,
                    beforeSend: function () {
                      a = !0;
                    },
                    success: function (e) {
                      if (((a = !1), e.success)) {
                        var t = e.data,
                          n = [];
                        d.each(t, function (e, t) {
                          n.push({
                            id: t.maqh,
                            text: t.name,
                          });
                        }),
                          i.html("").select2({
                            placeholder: "Chọn quận/huyện",
                            data: n,
                          });
                      }
                    },
                  });
              }
              var a = !1;
              d("body select.state_select:visible").each(function () {
                e(d(this).val()),
                  d(this, "body").on("change select2:select", function () {
                    e(d(this).val());
                  });
              });
            }
          ),
        d(".get_address_byphone").magnificPopup({
          type: "inline",
          midClick: !0,
          showCloseBtn: !1,
        });
      var c = !1;
      d("body").on("click", ".btn_get_address", function () {
        if (c) return !1;
        var i = d(this),
          e = d(this).closest("#get_address_content"),
          t = d("#sdt_get_address", e).val(),
          a = d(".get_address_content_mess", e),
          n = "";
        return t && /^0+(\d{9,10})$/.test(t)
          ? (a.html(""),
            0 < d("#g-recaptcha-response", e).length &&
            !(n = d("#g-recaptcha-response", e).val())
              ? a.html("Vui lòng nhập mã xác thực.")
              : d.ajax({
                  type: "post",
                  dataType: "json",
                  url: vncheckout_array.admin_ajax,
                  data: {
                    action: "get_address_byphone",
                    phone: t,
                    "g-recaptcha-response": n,
                  },
                  context: this,
                  beforeSend: function () {
                    a.html(vncheckout_array.loading_text),
                      i.addClass("devvn_loading"),
                      (c = !0);
                  },
                  success: function (e) {
                    if (e.success) {
                      if (
                        (d("#billing_city,#billing_address_2")
                          .html("")
                          .select2(),
                        e.data.billing.billing_state &&
                          (d("#billing_state")
                            .val(e.data.billing.billing_state)
                            .select2()
                            .trigger("change"),
                          d("#billing_state").val()))
                      ) {
                        var t = e.data.district,
                          n = new Option("", "");
                        if (
                          (d("#billing_city").append(n),
                          d.each(t, function (e, t) {
                            var n = new Option(t.name, t.maqh);
                            d("#billing_city").append(n);
                          }),
                          e.data.billing.billing_city &&
                            0 < d("#billing_address_2").length)
                        ) {
                          d("#billing_address_2").val(
                            e.data.billing.billing_address_2
                          );
                          (t = e.data.ward), (n = new Option("", ""));
                          d("#billing_address_2").append(n),
                            d.each(t, function (e, t) {
                              var n = new Option(t.name, t.xaid);
                              d("#billing_address_2").append(n);
                            });
                        }
                      }
                      d.each(e.data.billing, function (e, t) {
                        d("#" + e).is("select"), d("#" + e).val(t);
                      }),
                        a.html(""),
                        d("#billing_address_2").trigger("change"),
                        d.magnificPopup.close();
                    } else a.html(vncheckout_array.loadaddress_error);
                    i.removeClass("devvn_loading"), (c = !1);
                  },
                }),
            !1)
          : (a.html(vncheckout_array.phone_error), !1);
      }),
        d("body").on("click", ".btn_cancel", function () {
          var e = d(this).closest("#get_address_content"),
            t = d(".get_address_content_mess", e);
          return (
            e.removeClass("get_address_error"),
            d.magnificPopup.close(),
            (c = !1),
            t.html(""),
            0 < d("#billing_first_name").length
              ? d("#billing_first_name").focus()
              : d("#billing_last_name").focus(),
            !1
          );
        });
    });
  })(jQuery);
