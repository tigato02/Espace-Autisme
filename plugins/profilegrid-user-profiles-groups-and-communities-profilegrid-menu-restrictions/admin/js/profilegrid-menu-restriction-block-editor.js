( function( wp, pgMenuRestriction ) {
    if ( ! wp || ! wp.hooks || ! wp.element ) {
        return;
    }

    var addFilter = wp.hooks.addFilter;
    var createElement = wp.element.createElement;
    var Fragment = wp.element.Fragment;
    var createHigherOrderComponent = wp.compose.createHigherOrderComponent;
    var InspectorControls = wp.blockEditor ? wp.blockEditor.InspectorControls : wp.editor.InspectorControls;
    var PanelBody = wp.components.PanelBody;
    var RadioControl = wp.components.RadioControl;
    var CheckboxControl = wp.components.CheckboxControl;
    var __ = wp.i18n.__;

    var allowedBlocks = [ 'core/navigation-link', 'core/navigation-submenu' ];
    var groups = pgMenuRestriction && Array.isArray( pgMenuRestriction.groups ) ? pgMenuRestriction.groups : [];
    var visibilityOptions = pgMenuRestriction && Array.isArray( pgMenuRestriction.visibilityOptions )
        ? pgMenuRestriction.visibilityOptions
        : [];

    addFilter(
        'blocks.registerBlockType',
        'profilegrid-menu-restrictions/attributes',
        function( settings, name ) {
            if ( allowedBlocks.indexOf( name ) === -1 ) {
                return settings;
            }

            settings.attributes = Object.assign( {}, settings.attributes, {
                pgMenuVisibility: {
                    type: 'string',
                    default: ''
                },
                pgMenuGroups: {
                    type: 'array',
                    default: []
                }
            } );

            return settings;
        }
    );

    var withRestrictionControls = createHigherOrderComponent( function( BlockEdit ) {
        return function( props ) {
            if ( allowedBlocks.indexOf( props.name ) === -1 ) {
                return createElement( BlockEdit, props );
            }

            var attributes = props.attributes || {};
            var setAttributes = props.setAttributes;
            var visibility = attributes.pgMenuVisibility || '';
            var selectedGroups = Array.isArray( attributes.pgMenuGroups ) ? attributes.pgMenuGroups : [];
            var showGroups = visibility === '1' || visibility === '2' || visibility === '3';

            function toggleGroup( groupId, isChecked ) {
                var nextGroups = selectedGroups.slice( 0 );
                var index = nextGroups.indexOf( groupId );
                if ( isChecked && index === -1 ) {
                    nextGroups.push( groupId );
                } else if ( ! isChecked && index !== -1 ) {
                    nextGroups.splice( index, 1 );
                }
                setAttributes( { pgMenuGroups: nextGroups } );
            }

            return createElement(
                Fragment,
                null,
                createElement( BlockEdit, props ),
                createElement(
                    InspectorControls,
                    null,
                    createElement(
                        PanelBody,
                        { title: __( 'ProfileGrid Menu Restriction', 'profilegrid-menu-restrictions' ), initialOpen: true },
                        createElement( RadioControl, {
                            label: __( 'Restrict access to', 'profilegrid-menu-restrictions' ),
                            selected: visibility,
                            options: visibilityOptions,
                            onChange: function( value ) {
                                setAttributes( { pgMenuVisibility: value } );
                                if ( value !== '1' && value !== '2' && value !== '3' ) {
                                    setAttributes( { pgMenuGroups: [] } );
                                }
                            }
                        } ),
                        showGroups && groups.length
                            ? groups.map( function( group ) {
                                var groupId = parseInt( group.id, 10 );
                                return createElement( CheckboxControl, {
                                    key: groupId,
                                    label: group.name || ( __( 'Group', 'profilegrid-menu-restrictions' ) + ' ' + groupId ),
                                    checked: selectedGroups.indexOf( groupId ) !== -1,
                                    onChange: function( isChecked ) {
                                        toggleGroup( groupId, isChecked );
                                    }
                                } );
                            } )
                            : null
                    )
                )
            );
        };
    }, 'withRestrictionControls' );

    addFilter(
        'editor.BlockEdit',
        'profilegrid-menu-restrictions/inspector-controls',
        withRestrictionControls
    );
} )( window.wp, window.PGMenuRestriction );
