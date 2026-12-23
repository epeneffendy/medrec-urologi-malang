/**
 * Product:        Social - Premium Responsive Admin Template
 * Version:        v1.2.0
 * Copyright:      2013 CesarLab.com
 * License:        http://themeforest.net/licenses
 * Live Preview:   http://go.cesarlab.com/SocialAdminTemplate
 * Purchase:       http://go.cesarlab.com/PurchaseSocial
 *
*/

$(function() {
  var addTab, availableTags, dialog, form, spinner;
  //####### Buttons
  $("button,.button,#sampleButton").button();
    // Buttonset
  $("#radioset").buttonset();
  $("#format").buttonset();
    //####### Toolbar
  $("#play, #shuffle").button();
  $("#repeat").buttonset();
    //####### Accordion
  $("#menu-collapse").accordion({
    header: "h3"
  });
    // Dialog Link
  $("#dialog_link").click(function() {
    $("#dialog_simple").dialog("open");
    return false;
  });
    // Modal Link
  $("#modal_link").click(function() {
    $("#dialog-message").dialog("open");
    return false;
  });
  //hover states on the static widgets
  $("#dialog_link, #modal_link, ul#icons li").hover((function() {
    $(this).addClass("ui-state-hover");
  }), function() {
    $(this).removeClass("ui-state-hover");
  });
  // Dialog Simple
  $("#dialog_simple").dialog({
    autoOpen: false,
    width: 600,
    buttons: {
      Ok: function() {
        $(this).dialog("close");
      },
      Cancel: function() {
        $(this).dialog("close");
      }
    }
  });
    //####### Dialogs
  $("#dialog-message").dialog({
    autoOpen: false,
    modal: true,
    buttons: {
      Ok: function() {
        $(this).dialog("close");
      }
    }
  });
    // Remove focus from buttons
  $(".ui-dialog :button").blur();
    //####### Tabs
  $("#tabs2, #tabs, #tabs3").tabs();
  // modal dialog init: custom buttons and a "close" callback reseting the form inside
  dialog = $("#dialog2").dialog({
    autoOpen: false,
    modal: true,
    buttons: {
      Add: function() {
        addTab();
        $(this).dialog("close");
      },
      Cancel: function() {
        $(this).dialog("close");
      }
    },
    close: function() {
      form[0].reset();
    }
  });
    // addTab form: calls addTab function on submit and closes the dialog
  form = dialog.find("form").submit(function(event) {
    addTab();
    dialog.dialog("close");
    event.preventDefault();
  });
    // actual addTab function: adds new tab using the input from the form above
  addTab = function() {
    var id, label, li, tabContentHtml;
    label = tabTitle.val() || "Tab " + tabCounter;
    id = "tabs-" + tabCounter;
    li = $(tabTemplate.replace(/#\{href\}/g, "#" + id).replace(/#\{label\}/g, label));
    tabContentHtml = tabContent.val() || "Tab " + tabCounter + " content.";
    tabs.find(".ui-tabs-nav").append(li);
    tabs.append("<div id='" + id + "'><p>" + tabContentHtml + "</p></div>");
    tabs.tabs("refresh");
    tabCounter++;
  };
    // addTab button: just opens the dialog
  $("#add_tab").button().click(function() {
    dialog.dialog("open");
  });
    // close icon: removing the tab on click
  $("#tabs2").on("click", "span.ui-icon-close", function() {
    var panelId;
    panelId = $(this).closest("li").remove().attr("aria-controls");
    $("#" + panelId).remove();
    tabs.tabs("refresh");
  });
    //Combination examples (tabs) and open dialog
  $("#sampleButton").on("click", function(event) {
    event.preventDefault();
    $("#dialog_simple").dialog({
      autoOpen: true,
      modal: true,
      width: 600,
      buttons: {
        Save: function() {
          $(this).dialog("close");
        },
        Cancel: function() {
          $(this).dialog("close");
        }
      }
    });
  });
    //####### Datepicker
  $("#datepicker").datepicker({
    inline: true
  });
    //####### Slider
    // Horizontal slider
  $("#h-slider").slider({
    range: true,
    values: [17, 67]
  });
    // Vertical slider
  $("#v-slider").slider({
    orientation: "vertical",
    range: "min",
    min: 0,
    max: 100,
    value: 60,
    slide: function(event, ui) {
      $("#amount").val(ui.value);
    }
  });
  $("#amount").val($("#v-slider").slider("value"));
    // Autocomplete
  availableTags = ["ActionScript", "AppleScript", "Asp", "BASIC", "C", "C++", "Clojure", "COBOL", "ColdFusion", "Erlang", "Fortran", "Groovy", "Haskell", "Java", "JavaScript", "Lisp", "Perl", "PHP", "Python", "Ruby", "Scala", "Scheme"];
  $("#tags").autocomplete({
    source: availableTags
  });
    //####### Menu
  $("#menu").menu();
    //####### Spinner
  spinner = $("#spinner").spinner();
  $("#disable").click(function() {
    if (spinner.spinner("option", "disabled")) {
      spinner.spinner("enable");
    } else {
      spinner.spinner("disable");
    }
  });
  $("#destroy").click(function() {
    if (spinner.data("ui-spinner")) {
      spinner.spinner("destroy");
    } else {
      spinner.spinner();
    }
  });
  $("#getvalue").click(function() {
    alert(spinner.spinner("value"));
  });
  $("#setvalue").click(function() {
    spinner.spinner("value", 5);
  });
    //####### Tooltip
  $("#tooltip").tooltip();
    // Select a Date Range with datepicker
  $("#rangeBa").datepicker({
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 3,
    onClose: function(selectedDate) {
      $("#rangeBb").datepicker("option", "minDate", selectedDate);
    }
  });
  $("#rangeBb").datepicker({
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 3,
    onClose: function(selectedDate) {
      $("#rangeBa").datepicker("option", "maxDate", selectedDate);
    }
  });
  $("#from").datepicker({
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 3,
    onClose: function(selectedDate) {
      $("#to").datepicker("option", "minDate", selectedDate);
    }
  });
  $("#to").datepicker({
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 3,
    onClose: function(selectedDate) {
      $("#from").datepicker("option", "maxDate", selectedDate);
    }
  });
});
