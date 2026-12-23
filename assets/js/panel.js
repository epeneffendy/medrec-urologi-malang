/**
 * Product:        Social - Premium Responsive Admin Template
 * Version:        v1.2.0
 * Copyright:      2013 CesarLab.com
 * License:        http://themeforest.net/licenses
 * Live Preview:   http://go.cesarlab.com/SocialAdminTemplate
 * Purchase:       http://go.cesarlab.com/PurchaseSocial
 *
*/

var Panel;

Panel = (function($) {
  var config, handleAutoHideSidebarOption, handleDividersSideBarOption, handlePanelContainer, handleThemeOptions, init;
  config = {
    urlThemes: 'none'
  };
  /*
  */

  init = function(options) {
    $.extend(config, options);
    handlePanelContainer();
    handleDividersSideBarOption();
    handleAutoHideSidebarOption();
    handleThemeOptions();
  };
  /* Hide/Show Panel
  */

  handlePanelContainer = function() {
    /* Panel Trigger
    */
    $("#panel").clickOutside(function(event, obj) {
      var jqtarget;
      jqtarget = $(event.target);
      if (($(jqtarget).attr("id") === "template-settings") || ($(jqtarget).parent().attr("id") === "template-settings")) {
        obj.toggleClass("open", 500, "easeOutSine");
      } else {
        obj.removeClass("open", 500, "easeOutSine");
      }
    });
  };
  /* Dividers in the sidebar
  */

  handleDividersSideBarOption = function() {
    /*  Sidebar Options
    */
    $("#panel #sidebar-dividers").click(function() {
      var $sidebar;
      $sidebar = $(".social-sidebar");
      if ($(this).prop("checked")) {
        $sidebar.addClass("dividers");
        $.cookie('sidebar_dividers', 'true');
      } else {
        $sidebar.removeClass("dividers");
        $.cookie('sidebar_dividers', 'false');
      }
    });
  };
  /* Auto Hide Sidebar Option
  */

  handleAutoHideSidebarOption = function() {
    $("#panel #sidebar-autohide").click(function() {
      var $sidebar, $wraper;
      $sidebar = $(".social-sidebar");
      $wraper = $(".wraper");
      if ($(this).prop("checked")) {
        $sidebar.removeClass("sidebar-full");
        $sidebar.addClass("auto-hide");
        $wraper.removeClass("sidebar-full");
      } else {
        $sidebar.addClass("sidebar-full");
        $sidebar.removeClass("auto-hide");
        $wraper.addClass("sidebar-full");
      }
    });
  };
  /*  Navbar Options
  */

  handleThemeOptions = function() {
    $("select[name=\"colorpicker\"]").simplecolorpicker();
    $("select[name=\"colorpicker\"]").on("change", function() {
      var element, themeName, themeStyleSheet;
      themeStyleSheet = $("#theme");
      element = $("option:selected", this);
      if (typeof element.attr("data-class") !== 'undefined') {
        themeName = config.urlThemes + element.attr("data-class") + '.css';
      } else {
        themeName = '#none';
      }
      themeStyleSheet.attr('href', themeName);
    });
  };
  return {
    init: init
  };
})(jQuery);
