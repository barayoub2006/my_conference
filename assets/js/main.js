(function ($) {
  "use strict";

  function padTwo(num) {
    return String(Math.max(0, num)).padStart(2, "0");
  }

  function updateCountdown(targetMs) {
    const nowMs = Date.now();
    const diff = targetMs - nowMs;

    if (Number.isNaN(targetMs) || diff <= 0) {
      $("#daysCount").text("00");
      $("#hoursCount").text("00");
      $("#minsCount").text("00");
      $("#secsCount").text("00");
      return;
    }

    const totalSecs = Math.floor(diff / 1000);
    const days = Math.floor(totalSecs / 86400);
    const hours = Math.floor((totalSecs % 86400) / 3600);
    const mins = Math.floor((totalSecs % 3600) / 60);
    const secs = totalSecs % 60;

    $("#daysCount").text(padTwo(days));
    $("#hoursCount").text(padTwo(hours));
    $("#minsCount").text(padTwo(mins));
    $("#secsCount").text(padTwo(secs));
  }

  $(function () {
    $("#navToggle").on("click", function () {
      const $menu = $("#navMenu");
      const isOpen = $menu.hasClass("is-open");
      $menu.toggleClass("is-open", !isOpen);
      $(this).attr("aria-expanded", String(!isOpen));
    });

    const $timer = $("#eventTimer");
    if ($timer.length) {
      const targetStr = $timer.attr("data-target");
      const targetMs = Date.parse(targetStr);
      updateCountdown(targetMs);
      setInterval(function () {
        updateCountdown(targetMs);
      }, 1000);
    }
  });
})(jQuery);

