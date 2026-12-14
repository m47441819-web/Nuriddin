/* GitHub Pages (statik) nusxasi: PHP API o'rniga tayyor JSON ishlatiladi. */
(function ($) {
  if (!$) return;
  var dataP = null;
  function data() { return dataP || (dataP = $.getJSON('assets/static-data.json')); }
  function pageOf(url) {
    var m = url.match(/^([\w-]+)\.php(?:\?slug=(.+))?$/);
    if (!m) return 'index.html';
    return m[2] ? m[1] + '--' + decodeURIComponent(m[2]) + '.html' : m[1] + '.html';
  }
  var origGetJSON = $.getJSON;
  $.getJSON = function (url, params) {
    if (typeof url === 'string' && url.indexOf('api/gallery.php') !== -1) {
      var d = $.Deferred();
      data().done(function (all) {
        var cat = (params && params.category) || '';
        var items = all.gallery.filter(function (g) { return !cat || g.category === cat; });
        d.resolve({ success: true, count: items.length, items: items.slice(0, (params && params.limit) || 48) });
      }).fail(function () { d.reject(); });
      return d.promise();
    }
    if (typeof url === 'string' && url.indexOf('api/search.php') !== -1) {
      var d2 = $.Deferred();
      data().done(function (all) {
        var q = ((params && params.q) || '').toLocaleLowerCase('uz');
        var res = all.search.filter(function (s) { return s.hay.toLocaleLowerCase('uz').indexOf(q) !== -1; })
          .slice(0, 12).map(function (s) { return { type: s.type, title: s.title, subtitle: s.subtitle, url: pageOf(s.url) }; });
        d2.resolve({ success: true, results: res });
      }).fail(function () { d2.reject(); });
      return d2.promise();
    }
    return origGetJSON.apply(this, arguments);
  };
  var origAjax = $.ajax;
  $.ajax = function (opts) {
    if (opts && typeof opts.url === 'string' && opts.url.indexOf('api/contact') !== -1) {
      return $.Deferred().resolve({ success: true, message: "Rahmat! Bu saytning namoyish nusxasi — xabaringiz serverga yuborilmadi. Biz bilan telefon yoki Telegram orqali bog'laning." }).promise();
    }
    return origAjax.apply(this, arguments);
  };
})(window.jQuery);
