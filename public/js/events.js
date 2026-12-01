/* Liaison des événements (remplace les attributs onclick / oninput du HTML).
   Chaque élément portant data-action appelle la fonction du même nom :
   - data-arg   : argument passé à la fonction (nombre ou texte)
   - data-pass  : "event" (l'événement) ou "value" (la valeur du champ)
   - data-event : type d'événement (par défaut "click")                      */
document.querySelectorAll('[data-action]').forEach(function (el) {
  var type = el.dataset.event || 'click';
  el.addEventListener(type, function (event) {
    var fn = window[el.dataset.action];
    if (typeof fn !== 'function') return;
    if (el.dataset.pass === 'event') return fn(event);
    if (el.dataset.pass === 'value') return fn(el.value);
    if (el.dataset.arg !== undefined) {
      var arg = el.dataset.arg;
      try { arg = JSON.parse(arg); } catch (e) {}
      return fn(arg);
    }
    return fn();
  });
});
