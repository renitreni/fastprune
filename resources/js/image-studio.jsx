import { createRoot } from 'react-dom/client';
import CompressionStage from './stageshow/CompressionStage';
import ImageSavings from './Components/ImageSavings';

function mount(id, element) {
    const el = document.getElementById(id);
    if (el) createRoot(el).render(element);
}

mount('image-stage-mount', <CompressionStage />);
mount('image-savings-mount', <ImageSavings />);
