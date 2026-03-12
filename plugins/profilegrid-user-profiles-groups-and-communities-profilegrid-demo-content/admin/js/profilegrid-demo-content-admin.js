function pm_demo_content()
{   jQuery('#pm_import_demo_loader').show(200);
    jQuery("#pm_demo_import").ajaxForm({
        target: '#pm_import_hidden_field',
        success:    function() {
                jQuery('#pm_import_hidden_field').show(200);
                jQuery('#pm_import_demo_loader').hide(200);
                }
        }).submit();
        return false;
}
