import { useState } from 'react';

interface ExampleWidgetProps {
    heading?: string;
    initialCount?: number;
}

export default function ExampleWidget({ heading = 'React Widget', initialCount = 0 }: ExampleWidgetProps) {
    const [count, setCount] = useState(initialCount);

    return (
        <div className="card widget-card">
            <h3 className="widget-card__title">{heading}</h3>
            <p className="widget-card__description">
                This portion is rendered with React while the rest of the page can stay in Blade + Alpine.
            </p>

            <div className="widget-card__actions">
                <button className="button button--accent" type="button" onClick={() => setCount((value) => value + 1)}>
                    Increment
                </button>
                <span className="widget-card__count">Count: {count}</span>
            </div>
        </div>
    );
}
