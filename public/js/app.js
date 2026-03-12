/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./resources/js/app.js"
/*!*****************************!*\
  !*** ./resources/js/app.js ***!
  \*****************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _bootstrap__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./bootstrap */ "./resources/js/bootstrap.js");
/* harmony import */ var _bootstrap__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_bootstrap__WEBPACK_IMPORTED_MODULE_0__);
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
function _slicedToArray(r, e) { return _arrayWithHoles(r) || _iterableToArrayLimit(r, e) || _unsupportedIterableToArray(r, e) || _nonIterableRest(); }
function _nonIterableRest() { throw new TypeError("Invalid attempt to destructure non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _unsupportedIterableToArray(r, a) { if (r) { if ("string" == typeof r) return _arrayLikeToArray(r, a); var t = {}.toString.call(r).slice(8, -1); return "Object" === t && r.constructor && (t = r.constructor.name), "Map" === t || "Set" === t ? Array.from(r) : "Arguments" === t || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(t) ? _arrayLikeToArray(r, a) : void 0; } }
function _arrayLikeToArray(r, a) { (null == a || a > r.length) && (a = r.length); for (var e = 0, n = Array(a); e < a; e++) n[e] = r[e]; return n; }
function _iterableToArrayLimit(r, l) { var t = null == r ? null : "undefined" != typeof Symbol && r[Symbol.iterator] || r["@@iterator"]; if (null != t) { var e, n, i, u, a = [], f = !0, o = !1; try { if (i = (t = t.call(r)).next, 0 === l) { if (Object(t) !== t) return; f = !1; } else for (; !(f = (e = i.call(t)).done) && (a.push(e.value), a.length !== l); f = !0); } catch (r) { o = !0, n = r; } finally { try { if (!f && null != t["return"] && (u = t["return"](), Object(u) !== u)) return; } finally { if (o) throw n; } } return a; } }
function _arrayWithHoles(r) { if (Array.isArray(r)) return r; }
function _regenerator() { /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */ var e, t, r = "function" == typeof Symbol ? Symbol : {}, n = r.iterator || "@@iterator", o = r.toStringTag || "@@toStringTag"; function i(r, n, o, i) { var c = n && n.prototype instanceof Generator ? n : Generator, u = Object.create(c.prototype); return _regeneratorDefine2(u, "_invoke", function (r, n, o) { var i, c, u, f = 0, p = o || [], y = !1, G = { p: 0, n: 0, v: e, a: d, f: d.bind(e, 4), d: function d(t, r) { return i = t, c = 0, u = e, G.n = r, a; } }; function d(r, n) { for (c = r, u = n, t = 0; !y && f && !o && t < p.length; t++) { var o, i = p[t], d = G.p, l = i[2]; r > 3 ? (o = l === n) && (u = i[(c = i[4]) ? 5 : (c = 3, 3)], i[4] = i[5] = e) : i[0] <= d && ((o = r < 2 && d < i[1]) ? (c = 0, G.v = n, G.n = i[1]) : d < l && (o = r < 3 || i[0] > n || n > l) && (i[4] = r, i[5] = n, G.n = l, c = 0)); } if (o || r > 1) return a; throw y = !0, n; } return function (o, p, l) { if (f > 1) throw TypeError("Generator is already running"); for (y && 1 === p && d(p, l), c = p, u = l; (t = c < 2 ? e : u) || !y;) { i || (c ? c < 3 ? (c > 1 && (G.n = -1), d(c, u)) : G.n = u : G.v = u); try { if (f = 2, i) { if (c || (o = "next"), t = i[o]) { if (!(t = t.call(i, u))) throw TypeError("iterator result is not an object"); if (!t.done) return t; u = t.value, c < 2 && (c = 0); } else 1 === c && (t = i["return"]) && t.call(i), c < 2 && (u = TypeError("The iterator does not provide a '" + o + "' method"), c = 1); i = e; } else if ((t = (y = G.n < 0) ? u : r.call(n, G)) !== a) break; } catch (t) { i = e, c = 1, u = t; } finally { f = 1; } } return { value: t, done: y }; }; }(r, o, i), !0), u; } var a = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} t = Object.getPrototypeOf; var c = [][n] ? t(t([][n]())) : (_regeneratorDefine2(t = {}, n, function () { return this; }), t), u = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(c); function f(e) { return Object.setPrototypeOf ? Object.setPrototypeOf(e, GeneratorFunctionPrototype) : (e.__proto__ = GeneratorFunctionPrototype, _regeneratorDefine2(e, o, "GeneratorFunction")), e.prototype = Object.create(u), e; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, _regeneratorDefine2(u, "constructor", GeneratorFunctionPrototype), _regeneratorDefine2(GeneratorFunctionPrototype, "constructor", GeneratorFunction), GeneratorFunction.displayName = "GeneratorFunction", _regeneratorDefine2(GeneratorFunctionPrototype, o, "GeneratorFunction"), _regeneratorDefine2(u), _regeneratorDefine2(u, o, "Generator"), _regeneratorDefine2(u, n, function () { return this; }), _regeneratorDefine2(u, "toString", function () { return "[object Generator]"; }), (_regenerator = function _regenerator() { return { w: i, m: f }; })(); }
function _regeneratorDefine2(e, r, n, t) { var i = Object.defineProperty; try { i({}, "", {}); } catch (e) { i = 0; } _regeneratorDefine2 = function _regeneratorDefine(e, r, n, t) { function o(r, n) { _regeneratorDefine2(e, r, function (e) { return this._invoke(r, n, e); }); } r ? i ? i(e, r, { value: n, enumerable: !t, configurable: !t, writable: !t }) : e[r] = n : (o("next", 0), o("throw", 1), o("return", 2)); }, _regeneratorDefine2(e, r, n, t); }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }

var lazyModules = [{
  selector: '[data-lazy-module="charts"]',
  loader: function loader() {
    return __webpack_require__.e(/*! import() */ "resources_js_modules_charts_js").then(__webpack_require__.t.bind(__webpack_require__, /*! ./modules/charts */ "./resources/js/modules/charts.js", 23));
  }
}, {
  selector: '[data-lazy-module="maps"]',
  loader: function loader() {
    return __webpack_require__.e(/*! import() */ "resources_js_modules_maps_js").then(__webpack_require__.t.bind(__webpack_require__, /*! ./modules/maps */ "./resources/js/modules/maps.js", 23));
  }
}];
var loadedLazyModules = new Set();
function loadLazyModule(key, loader) {
  if (loadedLazyModules.has(key)) {
    return;
  }
  loadedLazyModules.add(key);
  loader()["catch"](function () {
    return loadedLazyModules["delete"](key);
  });
}
function initLazyModules() {
  if (!('IntersectionObserver' in window)) {
    lazyModules.forEach(function (_ref) {
      var selector = _ref.selector,
        loader = _ref.loader;
      if (document.querySelector(selector)) {
        loadLazyModule(selector, loader);
      }
    });
    return;
  }
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) {
        return;
      }
      lazyModules.forEach(function (_ref2) {
        var selector = _ref2.selector,
          loader = _ref2.loader;
        if (entry.target.matches(selector)) {
          loadLazyModule(selector, loader);
        }
      });
      observer.unobserve(entry.target);
    });
  }, {
    rootMargin: '300px 0px'
  });
  lazyModules.forEach(function (_ref3) {
    var selector = _ref3.selector;
    document.querySelectorAll(selector).forEach(function (el) {
      return observer.observe(el);
    });
  });
}
var SPA_SELECTORS = {
  main: 'main[data-spa-root]',
  sidebar: '#app-sidebar',
  navbar: '#app-navbar'
};
var CACHE_TTL = 1000 * 60 * 5;
function normalizeUrl(url) {
  try {
    var parsed = new URL(url, window.location.origin);
    parsed.hash = '';
    return parsed.pathname + parsed.search;
  } catch (error) {
    return url;
  }
}
var AppSpa = function () {
  var cache = new Map();
  var preloadPromises = new Map();
  var state = {
    csrf: '',
    loaderEl: null,
    loaderCount: 0,
    currentUrl: normalizeUrl(window.location.href)
  };
  var toast = function toast(message) {
    var type = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : 'success';
    if (typeof window.showToast === 'function') {
      window.showToast(message, type);
    } else if (type === 'error') {
      console.error(message);
    } else {
      console.log(message);
    }
  };
  var getCsrf = function getCsrf() {
    var _document$querySelect, _document$body;
    return state.csrf || ((_document$querySelect = document.querySelector('meta[name="csrf-token"]')) === null || _document$querySelect === void 0 ? void 0 : _document$querySelect.getAttribute('content')) || ((_document$body = document.body) === null || _document$body === void 0 || (_document$body = _document$body.dataset) === null || _document$body === void 0 ? void 0 : _document$body.csrfToken) || '';
  };
  function init() {
    state.csrf = getCsrf();
    state.loaderEl = document.getElementById('global-loader');
    bindAjaxForms();
    bindAjaxTriggers();
    initNavigation();
  }
  function showLoader() {
    state.loaderCount += 1;
    if (state.loaderEl) {
      state.loaderEl.classList.remove('hidden');
    }
  }
  function hideLoader() {
    state.loaderCount = Math.max(0, state.loaderCount - 1);
    if (state.loaderCount === 0 && state.loaderEl) {
      state.loaderEl.classList.add('hidden');
    }
  }
  function request(_x) {
    return _request.apply(this, arguments);
  }
  function _request() {
    _request = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee3(url) {
      var _ref0,
        _ref0$method,
        method,
        _ref0$body,
        body,
        _ref0$headers,
        headers,
        _ref0$skipLoader,
        skipLoader,
        finalHeaders,
        csrf,
        config,
        response,
        payload,
        error,
        _args3 = arguments;
      return _regenerator().w(function (_context3) {
        while (1) switch (_context3.p = _context3.n) {
          case 0:
            _ref0 = _args3.length > 1 && _args3[1] !== undefined ? _args3[1] : {}, _ref0$method = _ref0.method, method = _ref0$method === void 0 ? 'GET' : _ref0$method, _ref0$body = _ref0.body, body = _ref0$body === void 0 ? null : _ref0$body, _ref0$headers = _ref0.headers, headers = _ref0$headers === void 0 ? {} : _ref0$headers, _ref0$skipLoader = _ref0.skipLoader, skipLoader = _ref0$skipLoader === void 0 ? false : _ref0$skipLoader;
            finalHeaders = _objectSpread({
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json'
            }, headers);
            csrf = getCsrf();
            if (csrf && !finalHeaders['X-CSRF-TOKEN'] && method !== 'GET') {
              finalHeaders['X-CSRF-TOKEN'] = csrf;
            }
            config = {
              method: method,
              headers: finalHeaders,
              body: method === 'GET' ? null : body
            };
            if (!skipLoader) {
              showLoader();
            }
            _context3.p = 1;
            _context3.n = 2;
            return fetch(url, config);
          case 2:
            response = _context3.v;
            _context3.n = 3;
            return parseJsonResponse(response);
          case 3:
            payload = _context3.v;
            if (!(!response.ok || (payload === null || payload === void 0 ? void 0 : payload.success) === false)) {
              _context3.n = 4;
              break;
            }
            error = new Error(extractMessage(payload) || 'Não foi possível completar a operação.');
            error.payload = payload;
            error.status = response.status;
            throw error;
          case 4:
            return _context3.a(2, payload);
          case 5:
            _context3.p = 5;
            if (!skipLoader) {
              hideLoader();
            }
            return _context3.f(5);
          case 6:
            return _context3.a(2);
        }
      }, _callee3, null, [[1,, 5, 6]]);
    }));
    return _request.apply(this, arguments);
  }
  function parseJsonResponse(_x2) {
    return _parseJsonResponse.apply(this, arguments);
  }
  function _parseJsonResponse() {
    _parseJsonResponse = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee4(response) {
      var text, _t2;
      return _regenerator().w(function (_context4) {
        while (1) switch (_context4.p = _context4.n) {
          case 0:
            _context4.n = 1;
            return response.text();
          case 1:
            text = _context4.v;
            if (text) {
              _context4.n = 2;
              break;
            }
            return _context4.a(2, {});
          case 2:
            _context4.p = 2;
            return _context4.a(2, JSON.parse(text));
          case 3:
            _context4.p = 3;
            _t2 = _context4.v;
            return _context4.a(2, {
              message: text
            });
        }
      }, _callee4, null, [[2, 3]]);
    }));
    return _parseJsonResponse.apply(this, arguments);
  }
  function extractMessage(payload) {
    var fallback = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : '';
    if (!payload) {
      return fallback;
    }
    if (typeof payload.message === 'string') {
      return payload.message;
    }
    if (payload.errors) {
      var first = Object.values(payload.errors)[0];
      if (Array.isArray(first) && first.length) {
        return first[0];
      }
      if (typeof first === 'string') {
        return first;
      }
    }
    return fallback;
  }
  function bindAjaxForms() {
    document.addEventListener('submit', /*#__PURE__*/function () {
      var _ref4 = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee(event) {
        var form;
        return _regenerator().w(function (_context) {
          while (1) switch (_context.n) {
            case 0:
              if (event.target instanceof Element) {
                _context.n = 1;
                break;
              }
              return _context.a(2);
            case 1:
              form = event.target.closest('form');
              if (!(!form || !form.matches('[data-ajax]'))) {
                _context.n = 2;
                break;
              }
              return _context.a(2);
            case 2:
              event.preventDefault();
              _context.n = 3;
              return handleFormSubmit(form);
            case 3:
              return _context.a(2);
          }
        }, _callee);
      }));
      return function (_x3) {
        return _ref4.apply(this, arguments);
      };
    }());
  }
  function handleFormSubmit(_x4) {
    return _handleFormSubmit.apply(this, arguments);
  }
  function _handleFormSubmit() {
    _handleFormSubmit = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee5(form) {
      var method, formData, url, body, headers, params, data, _t3;
      return _regenerator().w(function (_context5) {
        while (1) switch (_context5.p = _context5.n) {
          case 0:
            clearFormErrors(form);
            method = (form.dataset.ajaxMethod || form.method || 'POST').toUpperCase();
            formData = new FormData(form);
            url = form.action;
            body = null;
            headers = {};
            if (method === 'GET') {
              params = new URLSearchParams(formData).toString();
              if (params) {
                url = "".concat(url).concat(url.includes('?') ? '&' : '?').concat(params);
              }
            } else if (form.dataset.ajaxJson === 'true') {
              body = JSON.stringify(Object.fromEntries(formData.entries()));
              headers['Content-Type'] = 'application/json';
            } else {
              body = formData;
            }
            _context5.p = 1;
            _context5.n = 2;
            return request(url, {
              method: method,
              body: body,
              headers: headers
            });
          case 2:
            data = _context5.v;
            handleSuccess(form, data);
            _context5.n = 4;
            break;
          case 3:
            _context5.p = 3;
            _t3 = _context5.v;
            handleError(form, _t3);
          case 4:
            return _context5.a(2);
        }
      }, _callee5, null, [[1, 3]]);
    }));
    return _handleFormSubmit.apply(this, arguments);
  }
  function bindAjaxTriggers() {
    document.addEventListener('click', /*#__PURE__*/function () {
      var _ref5 = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee2(event) {
        var trigger, confirmMessage, url, method, body, headers, data, message, _t;
        return _regenerator().w(function (_context2) {
          while (1) switch (_context2.p = _context2.n) {
            case 0:
              if (event.target instanceof Element) {
                _context2.n = 1;
                break;
              }
              return _context2.a(2);
            case 1:
              trigger = event.target.closest('[data-ajax-click]');
              if (trigger) {
                _context2.n = 2;
                break;
              }
              return _context2.a(2);
            case 2:
              event.preventDefault();
              confirmMessage = trigger.dataset.ajaxConfirm;
              if (!(confirmMessage && !window.confirm(confirmMessage))) {
                _context2.n = 3;
                break;
              }
              return _context2.a(2);
            case 3:
              url = trigger.dataset.ajaxUrl || trigger.getAttribute('href');
              if (url) {
                _context2.n = 4;
                break;
              }
              return _context2.a(2);
            case 4:
              method = (trigger.dataset.ajaxMethod || 'POST').toUpperCase();
              body = null;
              headers = {};
              if (trigger.dataset.ajaxPayload) {
                try {
                  body = JSON.stringify(JSON.parse(trigger.dataset.ajaxPayload));
                  headers['Content-Type'] = 'application/json';
                } catch (error) {
                  console.error('Invalid ajax payload', error);
                }
              }
              _context2.p = 5;
              _context2.n = 6;
              return request(url, {
                method: method,
                body: body,
                headers: headers,
                skipLoader: trigger.dataset.ajaxSkipLoader === 'true'
              });
            case 6:
              data = _context2.v;
              if (!data.redirect) {
                _context2.n = 7;
                break;
              }
              navigate(data.redirect);
              return _context2.a(2);
            case 7:
              if (data.message) {
                toast(data.message);
              }
              trigger.dispatchEvent(new CustomEvent('ajax:success', {
                detail: data
              }));
              _context2.n = 9;
              break;
            case 8:
              _context2.p = 8;
              _t = _context2.v;
              message = extractMessage(_t === null || _t === void 0 ? void 0 : _t.payload, (_t === null || _t === void 0 ? void 0 : _t.message) || 'Não foi possível completar a operação.');
              toast(message, 'error');
              trigger.dispatchEvent(new CustomEvent('ajax:error', {
                detail: (_t === null || _t === void 0 ? void 0 : _t.payload) || {}
              }));
            case 9:
              return _context2.a(2);
          }
        }, _callee2, null, [[5, 8]]);
      }));
      return function (_x5) {
        return _ref5.apply(this, arguments);
      };
    }());
  }
  function handleSuccess(form) {
    var data = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    if (data.redirect) {
      navigate(data.redirect);
      return;
    }
    if (data.fragments) {
      Object.entries(data.fragments).forEach(function (_ref6) {
        var _ref7 = _slicedToArray(_ref6, 2),
          selector = _ref7[0],
          html = _ref7[1];
        var target = document.querySelector(selector);
        if (target) {
          target.innerHTML = html;
        }
      });
    }
    applyUpdateFromForm(form);
    if (form.dataset.ajaxReset === 'true') {
      form.reset();
    }
    toast(data.message || form.dataset.ajaxSuccess || 'Operação realizada com sucesso.');
    form.dispatchEvent(new CustomEvent('ajax:success', {
      detail: data
    }));
  }
  function handleError(form, error) {
    var payload = (error === null || error === void 0 ? void 0 : error.payload) || {};
    var message = extractMessage(payload, (error === null || error === void 0 ? void 0 : error.message) || 'Não foi possível completar a operação.');
    toast(message, 'error');
    if (payload.errors) {
      setFieldErrors(form, payload.errors);
    }
    form.dispatchEvent(new CustomEvent('ajax:error', {
      detail: payload
    }));
  }
  function clearFormErrors(form) {
    form.querySelectorAll('[data-field-error]').forEach(function (el) {
      el.textContent = '';
    });
  }
  function setFieldErrors(form) {
    var errors = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    Object.entries(errors).forEach(function (_ref8) {
      var _ref9 = _slicedToArray(_ref8, 2),
        field = _ref9[0],
        messages = _ref9[1];
      var target = form.querySelector("[data-field-error=\"".concat(field, "\"]"));
      if (target) {
        var value = Array.isArray(messages) ? messages[0] : messages;
        target.textContent = value;
      }
    });
  }
  function applyUpdateFromForm(form) {
    var mapping = form.dataset.ajaxUpdate;
    if (!mapping) {
      return;
    }
    mapping.split(',').forEach(function (pair) {
      var _pair$split$map$filte = pair.split(':').map(function (item) {
          return item === null || item === void 0 ? void 0 : item.trim();
        }).filter(Boolean),
        _pair$split$map$filte2 = _slicedToArray(_pair$split$map$filte, 2),
        selector = _pair$split$map$filte2[0],
        field = _pair$split$map$filte2[1];
      if (!selector || !field) {
        return;
      }
      var target = document.querySelector(selector);
      var fieldElement = form.elements.namedItem(field);
      if (target && fieldElement) {
        var _fieldElement$value;
        var value = (_fieldElement$value = fieldElement.value) !== null && _fieldElement$value !== void 0 ? _fieldElement$value : '';
        target.textContent = value;
      }
    });
  }
  function initNavigation() {
    var main = document.querySelector(SPA_SELECTORS.main);
    if (main) {
      cacheSnapshot(state.currentUrl, snapshotFromDom());
    }
    document.addEventListener('click', function (event) {
      if (!(event.target instanceof Element)) {
        return;
      }
      var anchor = event.target.closest('a');
      if (!shouldHandleLink(event, anchor)) {
        return;
      }
      event.preventDefault();
      navigate(anchor.href);
    });
    var hoverHandler = function hoverHandler(event) {
      if (!(event.target instanceof Element)) {
        return;
      }
      var anchor = event.target.closest('a');
      if (!shouldHandleLink(event, anchor)) {
        return;
      }
      preload(anchor.href);
    };
    document.addEventListener('mouseover', hoverHandler, {
      capture: true
    });
    document.addEventListener('touchstart', hoverHandler, {
      capture: true
    });
    window.addEventListener('popstate', function (event) {
      var _event$state$scroll, _event$state;
      var targetUrl = normalizeUrl(window.location.href);
      navigate(targetUrl, {
        pushHistory: false,
        useCache: true,
        scroll: (_event$state$scroll = (_event$state = event.state) === null || _event$state === void 0 ? void 0 : _event$state.scroll) !== null && _event$state$scroll !== void 0 ? _event$state$scroll : 0,
        skipLoader: true
      });
    });
    window.addEventListener('beforeunload', function () {
      preserveScrollState();
    });
  }
  function shouldHandleLink(event, anchor) {
    if (!anchor || anchor.target === '_blank' || anchor.hasAttribute('download')) {
      return false;
    }
    if (anchor.dataset.noSpa === 'true' || anchor.dataset.turbo === 'false') {
      return false;
    }
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
      return false;
    }
    var href = anchor.getAttribute('href') || '';
    if (href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) {
      return false;
    }
    var url = new URL(anchor.href, window.location.origin);
    if (url.origin !== window.location.origin) {
      return false;
    }
    return true;
  }
  function preserveScrollState() {
    var current = normalizeUrl(window.location.href);
    history.replaceState({
      scroll: window.scrollY
    }, '', current);
  }
  function cacheSnapshot(url, snapshot) {
    if (!snapshot) {
      return;
    }
    cache.set(url, _objectSpread(_objectSpread({}, snapshot), {}, {
      storedAt: Date.now()
    }));
  }
  function getCachedSnapshot(url) {
    var cached = cache.get(url);
    if (!cached) {
      return null;
    }
    if (Date.now() - cached.storedAt > CACHE_TTL) {
      cache["delete"](url);
      return null;
    }
    return cached;
  }
  function snapshotFromDom() {
    var _doc$location;
    var doc = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : document;
    var main = doc.querySelector(SPA_SELECTORS.main);
    if (!main) {
      return null;
    }
    var sidebar = doc.querySelector(SPA_SELECTORS.sidebar);
    var navbar = doc.querySelector(SPA_SELECTORS.navbar);
    return {
      html: main.innerHTML,
      url: main.dataset.spaUrl || normalizeUrl(((_doc$location = doc.location) === null || _doc$location === void 0 ? void 0 : _doc$location.href) || window.location.href),
      title: doc.title || document.title,
      sidebar: sidebar ? sidebar.innerHTML : null,
      navbar: navbar ? navbar.innerHTML : null
    };
  }
  function fetchDocument(_x6) {
    return _fetchDocument.apply(this, arguments);
  }
  function _fetchDocument() {
    _fetchDocument = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee6(url) {
      var _ref1,
        _ref1$skipLoader,
        skipLoader,
        response,
        text,
        parser,
        doc,
        snapshot,
        _args6 = arguments;
      return _regenerator().w(function (_context6) {
        while (1) switch (_context6.p = _context6.n) {
          case 0:
            _ref1 = _args6.length > 1 && _args6[1] !== undefined ? _args6[1] : {}, _ref1$skipLoader = _ref1.skipLoader, skipLoader = _ref1$skipLoader === void 0 ? false : _ref1$skipLoader;
            if (!skipLoader) {
              showLoader();
            }
            _context6.p = 1;
            _context6.n = 2;
            return fetch(url, {
              headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-SPA': '1'
              },
              credentials: 'same-origin'
            });
          case 2:
            response = _context6.v;
            if (response.ok) {
              _context6.n = 3;
              break;
            }
            throw new Error('Não foi possível carregar a página.');
          case 3:
            _context6.n = 4;
            return response.text();
          case 4:
            text = _context6.v;
            parser = new DOMParser();
            doc = parser.parseFromString(text, 'text/html');
            snapshot = snapshotFromDom(doc);
            if (snapshot) {
              _context6.n = 5;
              break;
            }
            throw new Error('Conteúdo incompatível com SPA.');
          case 5:
            return _context6.a(2, snapshot);
          case 6:
            _context6.p = 6;
            if (!skipLoader) {
              hideLoader();
            }
            return _context6.f(6);
          case 7:
            return _context6.a(2);
        }
      }, _callee6, null, [[1,, 6, 7]]);
    }));
    return _fetchDocument.apply(this, arguments);
  }
  function navigate(_x7) {
    return _navigate.apply(this, arguments);
  }
  function _navigate() {
    _navigate = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee7(url) {
      var options,
        normalized,
        _options$pushHistory,
        pushHistory,
        _options$useCache,
        useCache,
        _options$scroll,
        scroll,
        _options$skipLoader,
        skipLoader,
        snapshot,
        _args7 = arguments,
        _t4;
      return _regenerator().w(function (_context7) {
        while (1) switch (_context7.p = _context7.n) {
          case 0:
            options = _args7.length > 1 && _args7[1] !== undefined ? _args7[1] : {};
            normalized = normalizeUrl(url);
            _options$pushHistory = options.pushHistory, pushHistory = _options$pushHistory === void 0 ? true : _options$pushHistory, _options$useCache = options.useCache, useCache = _options$useCache === void 0 ? true : _options$useCache, _options$scroll = options.scroll, scroll = _options$scroll === void 0 ? 0 : _options$scroll, _options$skipLoader = options.skipLoader, skipLoader = _options$skipLoader === void 0 ? false : _options$skipLoader;
            preserveScrollState();
            snapshot = useCache ? getCachedSnapshot(normalized) : null;
            if (snapshot) {
              _context7.n = 4;
              break;
            }
            _context7.p = 1;
            _context7.n = 2;
            return fetchDocument(normalized, {
              skipLoader: skipLoader
            });
          case 2:
            snapshot = _context7.v;
            cacheSnapshot(normalized, snapshot);
            _context7.n = 4;
            break;
          case 3:
            _context7.p = 3;
            _t4 = _context7.v;
            console.error(_t4);
            window.location.assign(url);
            return _context7.a(2);
          case 4:
            renderSnapshot(snapshot);
            if (pushHistory) {
              history.pushState({
                scroll: 0
              }, '', normalized);
            }
            window.scrollTo(0, scroll);
            state.currentUrl = normalized;
          case 5:
            return _context7.a(2);
        }
      }, _callee7, null, [[1, 3]]);
    }));
    return _navigate.apply(this, arguments);
  }
  function renderSnapshot(snapshot) {
    var main = document.querySelector(SPA_SELECTORS.main);
    if (main) {
      main.innerHTML = snapshot.html;
      main.dataset.spaUrl = snapshot.url;
    }
    if (snapshot.sidebar) {
      var sidebar = document.querySelector(SPA_SELECTORS.sidebar);
      if (sidebar) {
        sidebar.innerHTML = snapshot.sidebar;
      }
    }
    if (snapshot.navbar) {
      var navbar = document.querySelector(SPA_SELECTORS.navbar);
      if (navbar) {
        navbar.innerHTML = snapshot.navbar;
      }
    }
    if (snapshot.title) {
      document.title = snapshot.title;
    }
    hydrateInteractiveComponents();
    cacheSnapshot(snapshot.url, snapshot);
    document.dispatchEvent(new CustomEvent('spa:after-render', {
      detail: {
        url: snapshot.url
      }
    }));
  }
  function hydrateInteractiveComponents() {
    var _window$lucide;
    if (window.Alpine) {
      if (window.Alpine.flushAndStopDeferringMutations) {
        window.Alpine.flushAndStopDeferringMutations();
      }
      if (window.Alpine.initTree) {
        window.Alpine.initTree(document.body);
      }
    }
    if ((_window$lucide = window.lucide) !== null && _window$lucide !== void 0 && _window$lucide.createIcons) {
      window.lucide.createIcons();
    }
    initLazyModules();
  }
  function preload(_x8) {
    return _preload.apply(this, arguments);
  }
  function _preload() {
    _preload = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee8(url) {
      var normalized, preloadPromise;
      return _regenerator().w(function (_context8) {
        while (1) switch (_context8.n) {
          case 0:
            normalized = normalizeUrl(url);
            if (!(cache.has(normalized) || preloadPromises.has(normalized))) {
              _context8.n = 1;
              break;
            }
            return _context8.a(2);
          case 1:
            preloadPromise = fetchDocument(normalized, {
              skipLoader: true
            }).then(function (snapshot) {
              return cacheSnapshot(normalized, snapshot);
            })["catch"](function () {})["finally"](function () {
              return preloadPromises["delete"](normalized);
            });
            preloadPromises.set(normalized, preloadPromise);
          case 2:
            return _context8.a(2);
        }
      }, _callee8);
    }));
    return _preload.apply(this, arguments);
  }
  return {
    init: init,
    request: request,
    showLoader: showLoader,
    hideLoader: hideLoader,
    navigate: navigate,
    preload: preload
  };
}();
document.addEventListener('DOMContentLoaded', function () {
  initLazyModules();
  AppSpa.init();
});
window.AppSPA = AppSpa;

/***/ },

/***/ "./resources/js/bootstrap.js"
/*!***********************************!*\
  !*** ./resources/js/bootstrap.js ***!
  \***********************************/
() {

// Placeholder for JS bootstrap setup.

/***/ },

/***/ "./resources/css/app.css"
/*!*******************************!*\
  !*** ./resources/css/app.css ***!
  \*******************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Check if module exists (development only)
/******/ 		if (__webpack_modules__[moduleId] === undefined) {
/******/ 			var e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = __webpack_modules__;
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/chunk loaded */
/******/ 	(() => {
/******/ 		var deferred = [];
/******/ 		__webpack_require__.O = (result, chunkIds, fn, priority) => {
/******/ 			if(chunkIds) {
/******/ 				priority = priority || 0;
/******/ 				for(var i = deferred.length; i > 0 && deferred[i - 1][2] > priority; i--) deferred[i] = deferred[i - 1];
/******/ 				deferred[i] = [chunkIds, fn, priority];
/******/ 				return;
/******/ 			}
/******/ 			var notFulfilled = Infinity;
/******/ 			for (var i = 0; i < deferred.length; i++) {
/******/ 				var [chunkIds, fn, priority] = deferred[i];
/******/ 				var fulfilled = true;
/******/ 				for (var j = 0; j < chunkIds.length; j++) {
/******/ 					if ((priority & 1 === 0 || notFulfilled >= priority) && Object.keys(__webpack_require__.O).every((key) => (__webpack_require__.O[key](chunkIds[j])))) {
/******/ 						chunkIds.splice(j--, 1);
/******/ 					} else {
/******/ 						fulfilled = false;
/******/ 						if(priority < notFulfilled) notFulfilled = priority;
/******/ 					}
/******/ 				}
/******/ 				if(fulfilled) {
/******/ 					deferred.splice(i--, 1)
/******/ 					var r = fn();
/******/ 					if (r !== undefined) result = r;
/******/ 				}
/******/ 			}
/******/ 			return result;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/compat get default export */
/******/ 	(() => {
/******/ 		// getDefaultExport function for compatibility with non-harmony modules
/******/ 		__webpack_require__.n = (module) => {
/******/ 			var getter = module && module.__esModule ?
/******/ 				() => (module['default']) :
/******/ 				() => (module);
/******/ 			__webpack_require__.d(getter, { a: getter });
/******/ 			return getter;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/create fake namespace object */
/******/ 	(() => {
/******/ 		var getProto = Object.getPrototypeOf ? (obj) => (Object.getPrototypeOf(obj)) : (obj) => (obj.__proto__);
/******/ 		var leafPrototypes;
/******/ 		// create a fake namespace object
/******/ 		// mode & 1: value is a module id, require it
/******/ 		// mode & 2: merge all properties of value into the ns
/******/ 		// mode & 4: return value when already ns object
/******/ 		// mode & 16: return value when it's Promise-like
/******/ 		// mode & 8|1: behave like require
/******/ 		__webpack_require__.t = function(value, mode) {
/******/ 			if(mode & 1) value = this(value);
/******/ 			if(mode & 8) return value;
/******/ 			if(typeof value === 'object' && value) {
/******/ 				if((mode & 4) && value.__esModule) return value;
/******/ 				if((mode & 16) && typeof value.then === 'function') return value;
/******/ 			}
/******/ 			var ns = Object.create(null);
/******/ 			__webpack_require__.r(ns);
/******/ 			var def = {};
/******/ 			leafPrototypes = leafPrototypes || [null, getProto({}), getProto([]), getProto(getProto)];
/******/ 			for(var current = mode & 2 && value; (typeof current == 'object' || typeof current == 'function') && !~leafPrototypes.indexOf(current); current = getProto(current)) {
/******/ 				Object.getOwnPropertyNames(current).forEach((key) => (def[key] = () => (value[key])));
/******/ 			}
/******/ 			def['default'] = () => (value);
/******/ 			__webpack_require__.d(ns, def);
/******/ 			return ns;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/ensure chunk */
/******/ 	(() => {
/******/ 		__webpack_require__.f = {};
/******/ 		// This file contains only the entry chunk.
/******/ 		// The chunk loading function for additional chunks
/******/ 		__webpack_require__.e = (chunkId) => {
/******/ 			return Promise.all(Object.keys(__webpack_require__.f).reduce((promises, key) => {
/******/ 				__webpack_require__.f[key](chunkId, promises);
/******/ 				return promises;
/******/ 			}, []));
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/get javascript chunk filename */
/******/ 	(() => {
/******/ 		// This function allow to reference async chunks
/******/ 		__webpack_require__.u = (chunkId) => {
/******/ 			// return url for filenames not based on template
/******/ 			if ({"resources_js_modules_charts_js":1,"resources_js_modules_maps_js":1}[chunkId]) return "js/" + chunkId + ".js";
/******/ 			// return url for filenames based on template
/******/ 			return undefined;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/get mini-css chunk filename */
/******/ 	(() => {
/******/ 		// This function allow to reference all chunks
/******/ 		__webpack_require__.miniCssF = (chunkId) => {
/******/ 			// return url for filenames based on template
/******/ 			return "" + chunkId + ".css";
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/load script */
/******/ 	(() => {
/******/ 		var inProgress = {};
/******/ 		// data-webpack is not used as build has no uniqueName
/******/ 		// loadScript function to load a script via script tag
/******/ 		__webpack_require__.l = (url, done, key, chunkId) => {
/******/ 			if(inProgress[url]) { inProgress[url].push(done); return; }
/******/ 			var script, needAttach;
/******/ 			if(key !== undefined) {
/******/ 				var scripts = document.getElementsByTagName("script");
/******/ 				for(var i = 0; i < scripts.length; i++) {
/******/ 					var s = scripts[i];
/******/ 					if(s.getAttribute("src") == url) { script = s; break; }
/******/ 				}
/******/ 			}
/******/ 			if(!script) {
/******/ 				needAttach = true;
/******/ 				script = document.createElement('script');
/******/ 		
/******/ 				script.charset = 'utf-8';
/******/ 				if (__webpack_require__.nc) {
/******/ 					script.setAttribute("nonce", __webpack_require__.nc);
/******/ 				}
/******/ 		
/******/ 		
/******/ 				script.src = url;
/******/ 			}
/******/ 			inProgress[url] = [done];
/******/ 			var onScriptComplete = (prev, event) => {
/******/ 				// avoid mem leaks in IE.
/******/ 				script.onerror = script.onload = null;
/******/ 				clearTimeout(timeout);
/******/ 				var doneFns = inProgress[url];
/******/ 				delete inProgress[url];
/******/ 				script.parentNode && script.parentNode.removeChild(script);
/******/ 				doneFns && doneFns.forEach((fn) => (fn(event)));
/******/ 				if(prev) return prev(event);
/******/ 			}
/******/ 			var timeout = setTimeout(onScriptComplete.bind(null, undefined, { type: 'timeout', target: script }), 120000);
/******/ 			script.onerror = onScriptComplete.bind(null, script.onerror);
/******/ 			script.onload = onScriptComplete.bind(null, script.onload);
/******/ 			needAttach && document.head.appendChild(script);
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/publicPath */
/******/ 	(() => {
/******/ 		__webpack_require__.p = "/";
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/jsonp chunk loading */
/******/ 	(() => {
/******/ 		// no baseURI
/******/ 		
/******/ 		// object to store loaded and loading chunks
/******/ 		// undefined = chunk not loaded, null = chunk preloaded/prefetched
/******/ 		// [resolve, reject, Promise] = chunk loading, 0 = chunk loaded
/******/ 		var installedChunks = {
/******/ 			"/js/app": 0,
/******/ 			"css/app": 0
/******/ 		};
/******/ 		
/******/ 		__webpack_require__.f.j = (chunkId, promises) => {
/******/ 				// JSONP chunk loading for javascript
/******/ 				var installedChunkData = __webpack_require__.o(installedChunks, chunkId) ? installedChunks[chunkId] : undefined;
/******/ 				if(installedChunkData !== 0) { // 0 means "already installed".
/******/ 		
/******/ 					// a Promise means "currently loading".
/******/ 					if(installedChunkData) {
/******/ 						promises.push(installedChunkData[2]);
/******/ 					} else {
/******/ 						if("css/app" != chunkId) {
/******/ 							// setup Promise in chunk cache
/******/ 							var promise = new Promise((resolve, reject) => (installedChunkData = installedChunks[chunkId] = [resolve, reject]));
/******/ 							promises.push(installedChunkData[2] = promise);
/******/ 		
/******/ 							// start chunk loading
/******/ 							var url = __webpack_require__.p + __webpack_require__.u(chunkId);
/******/ 							// create error before stack unwound to get useful stacktrace later
/******/ 							var error = new Error();
/******/ 							var loadingEnded = (event) => {
/******/ 								if(__webpack_require__.o(installedChunks, chunkId)) {
/******/ 									installedChunkData = installedChunks[chunkId];
/******/ 									if(installedChunkData !== 0) installedChunks[chunkId] = undefined;
/******/ 									if(installedChunkData) {
/******/ 										var errorType = event && (event.type === 'load' ? 'missing' : event.type);
/******/ 										var realSrc = event && event.target && event.target.src;
/******/ 										error.message = 'Loading chunk ' + chunkId + ' failed.\n(' + errorType + ': ' + realSrc + ')';
/******/ 										error.name = 'ChunkLoadError';
/******/ 										error.type = errorType;
/******/ 										error.request = realSrc;
/******/ 										installedChunkData[1](error);
/******/ 									}
/******/ 								}
/******/ 							};
/******/ 							__webpack_require__.l(url, loadingEnded, "chunk-" + chunkId, chunkId);
/******/ 						} else installedChunks[chunkId] = 0;
/******/ 					}
/******/ 				}
/******/ 		};
/******/ 		
/******/ 		// no prefetching
/******/ 		
/******/ 		// no preloaded
/******/ 		
/******/ 		// no HMR
/******/ 		
/******/ 		// no HMR manifest
/******/ 		
/******/ 		__webpack_require__.O.j = (chunkId) => (installedChunks[chunkId] === 0);
/******/ 		
/******/ 		// install a JSONP callback for chunk loading
/******/ 		var webpackJsonpCallback = (parentChunkLoadingFunction, data) => {
/******/ 			var [chunkIds, moreModules, runtime] = data;
/******/ 			// add "moreModules" to the modules object,
/******/ 			// then flag all "chunkIds" as loaded and fire callback
/******/ 			var moduleId, chunkId, i = 0;
/******/ 			if(chunkIds.some((id) => (installedChunks[id] !== 0))) {
/******/ 				for(moduleId in moreModules) {
/******/ 					if(__webpack_require__.o(moreModules, moduleId)) {
/******/ 						__webpack_require__.m[moduleId] = moreModules[moduleId];
/******/ 					}
/******/ 				}
/******/ 				if(runtime) var result = runtime(__webpack_require__);
/******/ 			}
/******/ 			if(parentChunkLoadingFunction) parentChunkLoadingFunction(data);
/******/ 			for(;i < chunkIds.length; i++) {
/******/ 				chunkId = chunkIds[i];
/******/ 				if(__webpack_require__.o(installedChunks, chunkId) && installedChunks[chunkId]) {
/******/ 					installedChunks[chunkId][0]();
/******/ 				}
/******/ 				installedChunks[chunkId] = 0;
/******/ 			}
/******/ 			return __webpack_require__.O(result);
/******/ 		}
/******/ 		
/******/ 		var chunkLoadingGlobal = self["webpackChunk"] = self["webpackChunk"] || [];
/******/ 		chunkLoadingGlobal.forEach(webpackJsonpCallback.bind(null, 0));
/******/ 		chunkLoadingGlobal.push = webpackJsonpCallback.bind(null, chunkLoadingGlobal.push.bind(chunkLoadingGlobal));
/******/ 	})();
/******/ 	
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module depends on other loaded chunks and execution need to be delayed
/******/ 	__webpack_require__.O(undefined, ["css/app"], () => (__webpack_require__("./resources/js/app.js")))
/******/ 	var __webpack_exports__ = __webpack_require__.O(undefined, ["css/app"], () => (__webpack_require__("./resources/css/app.css")))
/******/ 	__webpack_exports__ = __webpack_require__.O(__webpack_exports__);
/******/ 	
/******/ })()
;