/**
 * Analyze headings in the Gutenberg blocks.
 * @param {Array} blocks 
 * @returns {number} Score out of 100
 */
export function analyzeHeadings(blocks) {
    if (!blocks || blocks.length === 0) return 0;
    
    const headingBlocks = blocks.filter(block => block.name === 'core/heading');
    
    if (headingBlocks.length === 0) return 0; // Needs headings
    
    // Check if we have an H2 (since H1 is usually the post title)
    const hasH2 = headingBlocks.some(block => block.attributes.level === 2);
    
    if (hasH2) return 100;
    
    return 80;
}
