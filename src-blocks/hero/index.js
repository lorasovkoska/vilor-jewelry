import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { BaseControl, Button, TextControl } from '@wordpress/components';

import metadata from './block.json';

registerBlockType(metadata.name, {
  edit: ({ attributes, setAttributes }) => {
    const blockProps = useBlockProps({ style: { display: 'flex', flexDirection: 'column', gap: '16px' } });

    return (
      <div {...blockProps}>
        <TextControl
          label="Heading"
          value={attributes.heading}
          onChange={(value) => setAttributes({ heading: value })}
        />

        <TextControl
          label="Button Text"
          value={attributes.buttonText}
          onChange={(value) => setAttributes({ buttonText: value })}
        />

        <TextControl
          label="Button URL"
          value={attributes.buttonUrl}
          onChange={(value) => setAttributes({ buttonUrl: value })}
        />

        <BaseControl label="Hero Image" style={{ flexShrink: 0 }}>
          <MediaUploadCheck>
            <MediaUpload
              onSelect={(media) => setAttributes({ imageUrl: media.url })}
              allowedTypes={['image']}
              render={({ open }) => (
                <div style={{ display: 'flex', flexDirection: 'column', gap: '8px' }}>
                  <div
                    style={{
                      width: '200px',
                      height: '120px',
                      border: '1px dashed #ccc',
                      borderRadius: '4px',
                      overflow: 'hidden',
                      display: 'flex',
                      alignItems: 'center',
                      justifyContent: 'center',
                      background: '#f9f9f9',
                      cursor: 'pointer',
                      position: 'relative',
                    }}
                    onClick={open}
                  >
                    {attributes.imageUrl ? (
                      <img
                        src={attributes.imageUrl}
                        alt="Hero preview"
                        style={{
                          width: '100%',
                          height: '100%',
                          objectFit: 'cover',
                          display: 'block',
                        }}
                      />
                    ) : (
                      <span style={{ color: '#666', fontSize: '13px' }}>Click to select</span>
                    )}
                  </div>
                  {attributes.imageUrl && (
                    <Button
                      variant="secondary"
                      isDestructive
                      size="small"
                      style={{ width: '200px', display: 'flex', justifyContent: 'center', alignItems: 'center' }}
                      onClick={(e) => {
                        e.stopPropagation();
                        setAttributes({ imageUrl: '' });
                      }}
                    >
                      Remove image
                    </Button>
                  )}
                </div>
              )}
            />
          </MediaUploadCheck>
        </BaseControl>

        <div style={{ marginTop: '8px', padding: '20px', background: '#f0f0f0', borderRadius: '8px' }}>
          <h3 style={{ marginTop: 0, marginBottom: '12px' }}>Preview</h3>
          <h2 style={{ fontSize: '32px', fontWeight: 'bold', marginBottom: '12px' }}>{attributes.heading}</h2>
          <button style={{ padding: '10px 20px', background: '#000', color: '#fff', border: 'none', marginBottom: '12px' }}>
            {attributes.buttonText}
          </button>
          {attributes.imageUrl && (
            <div>
              <img src={attributes.imageUrl} alt="" style={{ maxWidth: '200px', borderRadius: '4px', display: 'block' }} />
            </div>
          )}
        </div>
      </div>
    );
  },
});
