import { registerPlugin } from '@wordpress/plugins';
import { PluginSidebar } from '@wordpress/edit-post';
import { PanelBody, Button } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { analyzeHeadings } from './analyzers/HeadingAnalyzer';

const GEOSidebar = () => {
    const blocks = useSelect((select) => select('core/block-editor').getBlocks(), []);
    
    // Run local analyzers
    const headingScore = analyzeHeadings(blocks);

    return (
        <PluginSidebar
            name="geopress-sidebar"
            title="GEOPress AI"
            icon="admin-site-alt3"
        >
            <PanelBody title="AI Visibility Score" initialOpen={true}>
                <p><strong>Score:</strong> {headingScore}/100</p>
                <div style={{ marginTop: '20px' }}>
                    <h4>Suggestions:</h4>
                    {headingScore < 100 ? (
                        <ul style={{ paddingLeft: '20px', color: '#d63638' }}>
                            <li>Add more descriptive headings.</li>
                        </ul>
                    ) : (
                        <p style={{ color: '#00a32a' }}>Great heading structure!</p>
                    )}
                </div>
            </PanelBody>
            <PanelBody title="AI Summary (Server)" initialOpen={false}>
                <p>Generate an AI summary using the backend pipeline.</p>
                <Button variant="primary">Generate Summary</Button>
            </PanelBody>
        </PluginSidebar>
    );
};

// Register the plugin
registerPlugin('geopress-sidebar', {
    render: GEOSidebar,
});
