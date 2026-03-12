;(function ($) {
    $(document).ready(function () {

        /**
         * Search keyword loading
         */
        $('#searchInput,#searchbox').on('input keyup focus', function (e) {
            $('body').addClass('search-focused');
            $('form.ama-search-widget').css('z-index','999');
            $('form.header_search_form-4').css('z-index','999');
            $('.input-group').css('z-index','999');

            if (this.value.trim() === '') {
                $('#ama-search-result').addClass('no-result');
                $(".spinner").hide();
            } else {
                $('#ama-search-result').removeClass('no-result');
                $(".spinner").hide();
            }
        });

        $(".focus_overlay").click(function() {
            $('body').removeClass('search-focused');
            $('form.ama-search-widget').css('z-index','unset');
            $('form.header_search_form-4').css('z-index','unset');
        })

        function fetchResults() {
            let keyword = $('#searchInput').val();
            let noresult = $('#ama-search-result').attr('data-noresult');
            $('#ama-search-result').show();
            $('.all-search-results').show();
            if (keyword == "") {
                $('#ama-search-result').removeClass('ajax-search').html("")
            } else {
                $.ajax({
                    url: ama_local_object.ajaxurl,
                    type: 'post',
                    data: {action: 'ama_search_data_fetch', keyword: keyword},
                    beforeSend: function () {
                        $(".spinner").css('display', 'block');
                    },
                    success: function (data) {
                        if (data.length) {
                            $('#ama-search-result').addClass('ajax-search').html(data);
                            $(".spinner").hide();
                            $('#ama-search-result').removeClass('no-result');
                        } else {
                            var data_error = '<h5>' + noresult + '</h5>'
                            $('#ama-search-result').addClass('ajax-search').html(data_error);
                            $(".spinner").hide();    
                            $('#ama-search-result').removeClass('no-result');                   
                        }
                    }
                })
            }
        }
  
        $('.header_search_keyword ul li a').on('click', function (e) {
            e.preventDefault()
            var content = $(this).text()
            $('#searchInput,#searchbox').val(content).focus() 
            fetchResults();
        });
        
    })
})(jQuery);