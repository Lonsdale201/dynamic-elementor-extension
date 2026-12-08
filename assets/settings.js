/* global wp */
( function () {
    'use strict';

    const { createElement: el, useEffect, useRef, useState } = wp.element;
    const { Button, Card, CardBody, Notice, Spinner, TabPanel, TextareaControl, ToggleControl } = wp.components;
    const { __, sprintf } = wp.i18n;
    const path = '/dynamic-elements/v1/settings';

    function integration( section ) {
        if ( section === 'widgets' ) return 'widgets';
        if ( section === 'builders' || section === 'global_tags' ) return 'wordpress';
        if ( section.startsWith( 'ld_' ) || section === 'wp_bar_learndash_informations' ) return 'learndash';
        return 'woocommerce';
    }

    function SettingsSection( { id, section, fields, values, onChange, saving } ) {
        const controls = Object.entries( fields ).filter( ( [ , field ] ) => field.section === id );
        return el( Card, { as: 'section', className: 'dee-card' },
            el( CardBody, null,
                el( 'h2', null, section.title ),
                el( 'p', { id: 'dee-help-' + id, className: 'description', dangerouslySetInnerHTML: { __html: section.description } } ),
                el( 'div', { className: 'dee-controls' }, controls.map( ( [ key, field ] ) => {
                    const props = { key, label: field.label, disabled: saving, onChange: ( value ) => onChange( key, value ) };
                    return field.type === 'toggle'
                        ? el( ToggleControl, { ...props, checked: values[ key ], help: field.help || undefined, __nextHasNoMarginBottom: true } )
                        : el( TextareaControl, { ...props, 'aria-describedby': 'dee-help-' + id, rows: 5, value: values[ key ], __nextHasNoMarginBottom: true } );
                } ) )
            )
        );
    }

    function resourceIcon( name ) {
        return el( 'span', { className: 'dashicons dashicons-' + name, 'aria-hidden': true } );
    }

    function ResourceSection( { title, className, children } ) {
        return el( Card, { as: 'section', className: 'dee-resource-section ' + className }, el( CardBody, null,
            el( 'h2', null, title ), children
        ) );
    }

    function Resources( { resources } ) {
        const { plugin, integrations, roadmap, projects, contact } = resources;
        const guide = plugin.items.find( ( item ) => item.featured );
        return el( 'div', { className: 'dee-resources' },
            guide && el( 'section', { className: 'dee-guide' },
                resourceIcon( 'book-alt' ),
                el( 'h2', null, guide.label ),
                el( 'p', null, guide.detail ),
                el( Button, { href: guide.links[ 0 ].url, variant: 'secondary' }, guide.links[ 0 ].text )
            ),
            el( ResourceSection, { title: plugin.title, className: 'dee-project-links' },
                el( 'ul', null, plugin.items.filter( ( item ) => ! item.featured ).map( ( item ) =>
                    el( 'li', { key: item.links[ 0 ].url }, el( 'a', { href: item.links[ 0 ].url },
                        resourceIcon( item.icon ), item.label, resourceIcon( 'arrow-right-alt' )
                    ) )
                ) )
            ),
            el( ResourceSection, { title: integrations.title, className: 'dee-integrations' },
                el( 'ul', null, integrations.items.map( ( item ) =>
                    el( 'li', { key: item.links[ 0 ].url }, el( 'a', { href: item.links[ 0 ].url }, item.label ) )
                ) )
            ),
            el( ResourceSection, { title: roadmap.title, className: 'dee-roadmap' },
                [ false, true ].map( ( done ) => el( 'details', { key: String( done ), open: ! done },
                    el( 'summary', null, done ? __( 'Completed', 'hw-ele-woo-dynamic' ) : __( 'Planned', 'hw-ele-woo-dynamic' ) ),
                    el( 'ul', null, roadmap.items.filter( ( item ) => item.done === done ).map( ( item ) =>
                        el( 'li', { key: item.label }, item.label )
                    ) )
                ) )
            ),
            el( ResourceSection, { title: projects.title, className: 'dee-projects' },
                el( 'ul', null, projects.items.map( ( item ) => {
                    const [ primary, ...others ] = item.links;
                    return el( 'li', { key: primary.url },
                        el( 'h3', null, el( 'a', { href: primary.url }, item.label ) ),
                        el( 'p', null, item.detail ),
                        others.filter( ( link ) => link.url !== primary.url ).map( ( link ) =>
                            el( 'a', { key: link.url, href: link.url }, link.text,
                                el( 'span', { className: 'screen-reader-text' }, ' (' + item.label + ')' ) )
                        )
                    );
                } ) )
            ),
            el( ResourceSection, { title: contact.title, className: 'dee-contact' },
                el( 'dl', null, contact.items.map( ( item ) => el( 'div', { key: item.label },
                    el( 'dt', null, item.label ),
                    el( 'dd', null, item.links ? item.links.map( ( link ) =>
                        el( 'a', { key: link.url, href: link.url }, link.text ) ) : item.detail )
                ) ) )
            )
        );
    }

    function Changelog( { entries } ) {
        return el( Card, { className: 'dee-card' }, el( CardBody, null,
            el( 'h2', null, __( 'Changelog', 'hw-ele-woo-dynamic' ) ),
            entries.map( ( item, index ) => el( 'details', { key: item.label, open: index === 0 },
                el( 'summary', null, item.label ),
                el( 'ul', null, item.notes.map( ( note, i ) => el( 'li', { key: i }, note ) ) )
            ) )
        ) );
    }

    function Settings( { screen: initialScreen } ) {
        const [ screen, setScreen ] = useState( initialScreen );
        const [ baseline, setBaseline ] = useState( screen.values );
        const [ draft, setDraft ] = useState( screen.values );
        const [ saving, setSaving ] = useState( false );
        const [ notice, setNotice ] = useState( null );
        const pending = useRef( false );
        const changed = Object.keys( draft ).filter( ( key ) => draft[ key ] !== baseline[ key ] );
        const dirty = changed.length > 0;
        const sections = Object.entries( screen.sections );
        const tabs = [
            { name: 'wordpress', title: 'WordPress' },
            { name: 'widgets', title: __( 'Widgets', 'hw-ele-woo-dynamic' ) },
            { name: 'woocommerce', title: 'WooCommerce' },
            { name: 'learndash', title: 'LearnDash' },
        ].filter( ( tab ) => sections.some( ( [ id ] ) => integration( id ) === tab.name ) );
        tabs.push(
            { name: 'resources', title: __( 'Resources', 'hw-ele-woo-dynamic' ) },
            { name: 'changelog', title: __( 'Changelog', 'hw-ele-woo-dynamic' ) }
        );
        const requested = new URLSearchParams( window.location.search ).get( 'tab' );
        const initialTabName = tabs.some( ( tab ) => tab.name === requested ) ? requested : tabs[ 0 ].name;

        useEffect( () => {
            if ( ! dirty ) return;
            function warn( event ) { event.preventDefault(); event.returnValue = ''; }
            window.addEventListener( 'beforeunload', warn );
            return () => window.removeEventListener( 'beforeunload', warn );
        }, [ dirty ] );

        function edit( key, value ) {
            setDraft( ( previous ) => ( { ...previous, [ key ]: value } ) );
            if ( ! notice?.conflict ) setNotice( null );
        }

        function focusTab() {
            document.querySelector( '#dee-settings-root [role="tab"][aria-selected="true"]' )?.focus();
        }

        function discard() {
            const latest = notice?.conflict
                ? { ...baseline, [ notice.conflict.field ]: notice.conflict.value } : baseline;
            setBaseline( latest );
            setDraft( latest );
            setNotice( { status: 'info', text: __( 'Changes discarded.', 'hw-ele-woo-dynamic' ) } );
            focusTab();
        }

        function resolveConflict( useSaved ) {
            const { field, value } = notice.conflict;
            setBaseline( ( previous ) => ( { ...previous, [ field ]: value } ) );
            if ( useSaved ) setDraft( ( previous ) => ( { ...previous, [ field ]: value } ) );
            setNotice( null );
            focusTab();
        }

        async function save( event ) {
            if ( pending.current || ! dirty ) return;
            const saveButton = event.currentTarget;
            const hadFocus = document.activeElement === saveButton;
            pending.current = true;
            setSaving( true );
            setNotice( null );
            const changes = {};
            changed.forEach( ( key ) => { changes[ key ] = { from: baseline[ key ], to: draft[ key ] }; } );
            try {
                const saved = await wp.apiFetch( { path, method: 'PUT', data: { changes } } );
                // The clean Resources view hides the toolbar. Keep keyboard users in the active tab.
                if ( hadFocus && document.querySelector( '#dee-settings-root .dee-resources' ) &&
                    ( document.activeElement === saveButton || document.activeElement === document.body ) ) {
                    focusTab();
                }
                setScreen( saved );
                setBaseline( saved.values );
                setDraft( saved.values );
                setNotice( { status: 'success', text: __( 'Settings saved.', 'hw-ele-woo-dynamic' ) } );
            } catch ( error ) {
                const field = screen.fields[ error.data?.field ];
                if ( error.code === 'dee_conflict' && field ) {
                    const savedValue = field.type === 'toggle'
                        ? ( error.data.value ? __( 'On', 'hw-ele-woo-dynamic' ) : __( 'Off', 'hw-ele-woo-dynamic' ) )
                        : error.data.value;
                    setNotice( {
                        status: 'warning',
                        conflict: error.data,
                        // Translators: 1: section title, 2: field label, 3: stored value.
                        text: sprintf( __( '%1$s — %2$s changed in another session. Saved value: “%3$s”.', 'hw-ele-woo-dynamic' ),
                            screen.sections[ field.section ].title, field.label, savedValue )
                    } );
                } else {
                    setNotice( { status: 'error', text: error.message || __( 'Could not save settings.', 'hw-ele-woo-dynamic' ) } );
                }
            } finally {
                pending.current = false;
                setSaving( false );
            }
        }

        function selectTab( name ) {
            const url = new URL( window.location.href );
            url.searchParams.set( 'tab', name );
            window.history.replaceState( null, '', url );
        }

        return el( wp.element.Fragment, null,
            el( TabPanel, { tabs, initialTabName, onSelect: selectTab, className: 'dee-tabs' }, ( tab ) => {
                if ( tab.name === 'changelog' ) return el( Changelog, { entries: screen.resources.changelog.items } );
                if ( tab.name === 'resources' ) return el( Resources, { resources: screen.resources } );
                return sections.filter( ( [ id ] ) => integration( id ) === tab.name )
                    .map( ( [ id, section ] ) => el( SettingsSection, {
                        key: id, id, section, fields: screen.fields, values: draft, onChange: edit, saving
                    } ) );
            } ),
            notice && el( Notice, { status: notice.status, isDismissible: false,
                actions: notice.conflict ? [
                    { label: __( 'Keep my edit', 'hw-ele-woo-dynamic' ), onClick: () => resolveConflict( false ) },
                    { label: __( 'Use saved value', 'hw-ele-woo-dynamic' ), onClick: () => resolveConflict( true ) }
                ] : undefined
            }, notice.text ),
            el( 'div', { className: dirty ? 'dee-actions' : 'dee-actions is-clean' },
                el( 'span', { role: 'status' }, dirty ? __( 'Unsaved changes', 'hw-ele-woo-dynamic' ) : '' ),
                dirty && el( Button, { variant: 'tertiary', disabled: saving, onClick: discard },
                    __( 'Discard changes', 'hw-ele-woo-dynamic' ) ),
                el( Button, { variant: 'primary', disabled: ! dirty || saving || !! notice?.conflict, isBusy: saving, onClick: save },
                    __( 'Save changes', 'hw-ele-woo-dynamic' ) )
            )
        );
    }

    function App() {
        const [ screen, setScreen ] = useState( null );
        const [ error, setError ] = useState( '' );
        const [ attempt, setAttempt ] = useState( 0 );
        useEffect( () => {
            let active = true;
            wp.apiFetch( { path } ).then( ( data ) => { if ( active ) setScreen( data ); } )
                .catch( ( reason ) => { if ( active ) setError( reason.message || __( 'Could not load settings.', 'hw-ele-woo-dynamic' ) ); } );
            return () => { active = false; };
        }, [ attempt ] );
        if ( error ) return el( Notice, { status: 'error', isDismissible: false }, error, ' ',
            el( Button, { variant: 'secondary', onClick: () => { setError( '' ); setAttempt( attempt + 1 ); } }, __( 'Retry', 'hw-ele-woo-dynamic' ) ) );
        if ( ! screen ) return el( 'p', { role: 'status' }, el( Spinner ), __( 'Loading settings…', 'hw-ele-woo-dynamic' ) );
        return el( Settings, { screen } );
    }

    wp.domReady( () => {
        const root = document.getElementById( 'dee-settings-root' );
        if ( ! root ) return;
        if ( wp.element.createRoot ) wp.element.createRoot( root ).render( el( App ) );
        else wp.element.render( el( App ), root );
    } );
}() );
