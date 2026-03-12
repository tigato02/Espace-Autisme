jQuery(document).ready(function () {
    jQuery('.group_leader_primary').select2({ width: 'resolve',placeholder: pm_group_multi_admins_admin.select_primary_admin});
});

jQuery(document).ready(function () {
    jQuery('.group_leader_secondary').select2({
        placeholder: pm_group_multi_admins_admin.select_multiple_secondary_admin,
        width: 'resolve',
        language: {
      noResults: function() {
        return pm_group_multi_admins_admin.no_user;
      },
    },
        templateResult: formatOptions
        });
        function formatOptions (state) {
          if (!state.id) { return state.text; }
           var $state = jQuery(
           '<img src="' + state.element.dataset.img + '" width="26" height="26" class="user-profile-image" /><span> ' + state.text + '</span>'
          );
          return $state;
        }
    jQuery('.select2-container').on('click', function() {
        jQuery(".select2-dropdown--below").parent().addClass("pm_select2_dropdown");
  });

});


