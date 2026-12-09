import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { TextControl } from '@wordpress/components';
import { useEntityProp } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

function ServiceMetaPanel() {
    // Only render this panel when editing a compliance_service post.
    const postType = useSelect(
        (select) => select('core/editor').getCurrentPostType(),
        []
    );

    // Read & update registered post meta directly via the WordPress REST API.
    const [meta, setMeta] = useEntityProp('postType', 'compliance_service', 'meta');

    if ('compliance_service' !== postType || !meta) {
        return null;
    }

    const updateField = (key, value) => {
        setMeta({ ...meta, [key]: value });
    };

    return (
        <PluginDocumentSettingPanel
            name="lra-service-specs"
            title={__('Service Specifications', 'lra-services-gutenberg-core')}
        >
            <TextControl
                label={__('Statutory Standard Code', 'lra-services-gutenberg-core')}
                help={__('e.g. ACOP L8 / BS 8580-1', 'lra-services-gutenberg-core')}
                value={meta.lra_statutory_code || ''}
                onChange={(val) => updateField('lra_statutory_code', val)}
                __nextHasNoMarginBottom
            />
            <TextControl
                label={__('SLA / Turnaround Time', 'lra-services-gutenberg-core')}
                help={__('e.g. 5 Working Days', 'lra-services-gutenberg-core')}
                value={meta.lra_sla_turnaround || ''}
                onChange={(val) => updateField('lra_sla_turnaround', val)}
                __nextHasNoMarginBottom
            />
            <TextControl
                label={__('Compliance Frequency', 'lra-services-gutenberg-core')}
                help={__('e.g. Every 24 Months', 'lra-services-gutenberg-core')}
                value={meta.lra_compliance_frequency || ''}
                onChange={(val) => updateField('lra_compliance_frequency', val)}
                __nextHasNoMarginBottom
            />
            <TextControl
                label={__('Starting Audit Fee (£)', 'lra-services-gutenberg-core')}
                type="number"
                min="0"
                value={meta.lra_starting_fee ?? 0}
                onChange={(val) => updateField('lra_starting_fee', parseInt(val, 10) || 0)}
                __nextHasNoMarginBottom
            />
        </PluginDocumentSettingPanel>
    );
}

registerPlugin('lra-service-meta-panel', {
    render: ServiceMetaPanel,
});
