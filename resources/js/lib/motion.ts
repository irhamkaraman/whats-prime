import { animate, inView, spring, stagger } from 'motion';
import type { Action } from 'svelte/action';

export type MotionRevealOptions = {
    delay?: number;
    duration?: number;
    y?: number;
    scale?: number;
    once?: boolean;
};

export type MotionStaggerOptions = {
    selector?: string;
    delayStep?: number;
    duration?: number;
    y?: number;
};

export type MotionHeroFloatOptions = {
    y?: number;
    duration?: number;
};

function prefersReducedMotion(): boolean {
    if (typeof window === 'undefined') {
        return true;
    }

    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export const motionReveal: Action<
    HTMLElement,
    MotionRevealOptions | undefined
> = (node, options = {}) => {
    if (prefersReducedMotion()) {
        return {};
    }

    const {
        delay = 0,
        duration = 0.55,
        y = 20,
        scale = 0.985,
        once = true,
    } = options;

    const rect = node.getBoundingClientRect();
    const isInitiallyVisible =
        typeof window !== 'undefined' && rect.top < window.innerHeight * 0.95;

    if (isInitiallyVisible) {
        node.style.opacity = '0';
        node.style.transform = `translateY(${y}px) scale(${scale})`;
    }

    let stopInView: VoidFunction | undefined;
    let activeControls: { stop?: () => void } | undefined;

    stopInView = inView(
        node,
        () => {
            activeControls = animate(
                node,
                {
                    opacity: [isInitiallyVisible ? 0 : 0.7, 1],
                    y: [y, 0],
                    scale: [scale, 1],
                },
                {
                    duration,
                    delay,
                    ease: [0.22, 1, 0.36, 1],
                },
            );

            if (!once) {
                return () => {
                    activeControls?.stop?.();
                };
            }

            return undefined;
        },
        { amount: 'some' },
    );

    return {
        destroy() {
            stopInView?.();
            activeControls?.stop?.();
        },
    };
};

export const motionStagger: Action<
    HTMLElement,
    MotionStaggerOptions | undefined
> = (node, options = {}) => {
    if (prefersReducedMotion()) {
        return {};
    }

    const {
        selector = ':scope > *',
        delayStep = 0.07,
        duration = 0.5,
        y = 18,
    } = options;

    const children = Array.from(node.querySelectorAll<HTMLElement>(selector));

    if (children.length === 0) {
        return {};
    }

    const rect = node.getBoundingClientRect();
    const isInitiallyVisible =
        typeof window !== 'undefined' && rect.top < window.innerHeight * 0.95;

    if (isInitiallyVisible) {
        for (const child of children) {
            child.style.opacity = '0';
            child.style.transform = `translateY(${y}px)`;
        }
    }

    let activeControls: { stop?: () => void } | undefined;

    const stopInView = inView(
        node,
        () => {
            activeControls = animate(
                children,
                { opacity: [isInitiallyVisible ? 0 : 0.7, 1], y: [y, 0] },
                {
                    duration,
                    delay: stagger(delayStep),
                    ease: [0.22, 1, 0.36, 1],
                },
            );
        },
        { amount: 'some' },
    );

    return {
        destroy() {
            stopInView();
            activeControls?.stop?.();
        },
    };
};

export const motionHeroFloat: Action<
    HTMLElement,
    MotionHeroFloatOptions | undefined
> = (node, options = {}) => {
    if (prefersReducedMotion()) {
        return {};
    }

    const { y = 8, duration = 4.2 } = options;

    const controls = animate(
        node,
        { y: [0, -y, 0] },
        {
            duration,
            repeat: Infinity,
            ease: 'easeInOut',
        },
    );

    return {
        destroy() {
            controls.stop();
        },
    };
};

export const springPop: Action<HTMLElement> = (node) => {
    if (prefersReducedMotion()) {
        return {};
    }

    const controls = animate(
        node,
        { opacity: [0, 1], scale: [0.94, 1] },
        {
            type: spring,
            stiffness: 360,
            damping: 28,
        },
    );

    return {
        destroy() {
            controls.stop();
        },
    };
};
