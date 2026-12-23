
 <!-- BEGIN SETTINGS PANEL -->
        <div id="panel">
           <div class="content">
                <h3 class="text-center">Options</h3>
                <h4>Sidebar</h4>
                <label class="checkbox">
                  <input type="checkbox" id="sidebar-autohide" value="option1">
                  Auto Hide
                </label>

               

                <label class="checkbox">
                  <input type="checkbox" id="sidebar-dividers" value="option2">
                  Dividers
                </label>
                <hr>
                <h4>Themes</h4>
                <select name="colorpicker">
                  <option value="#fafafa">Light</option>
                  <option value="#3b5998" data-class="blue">Blue</option>
                  <option value="#51a351" data-class="green">Green</option>
                  <option value="#f89406" data-class="orange">Orange</option>
                </select>
           </div>
  </div>
  <!-- END SETTINGS PANEL -->
<script type="text/javascript">
  
  

  var isCB = localStorage.sidefull;


  if(isCB == 'enable'){
    $('#sidebar-autohide').attr('checked', true);
    $(".social-sidebar").removeClass("sidebar-full").addClass("auto-hide");
     $(".wraper").removeClass("sidebar-full");
  }else{

    $('#sidebar-autohide').attr('checked', false);
    $(".social-sidebar").removeClass("auto-hide").addClass("sidebar-full");
    $(".wraper").addClass("sidebar-full");
  }

  $('#sidebar-autohide').change(function() {
      var isChecked = $("#sidebar-autohide").prop('checked');
      
      if(isChecked){
        
        localStorage.sidefull="enable";
      }else{
        
        localStorage.sidefull="disable";
        $(".wraper").addClass("sidebar-full");
      }
  });
</script>