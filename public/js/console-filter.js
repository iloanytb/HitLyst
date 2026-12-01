/* Filtre les avertissements de dev du CDN Tailwind dans la console */
(function(){
  var _w = console.warn;
  console.warn = function() {
    if (arguments[0] && typeof arguments[0] === 'string' && arguments[0].indexOf('cdn.tailwindcss.com') !== -1) return;
    _w.apply(console, arguments);
  };
})();
