import React from 'react'

const FloatingLabel = ({ title, dotPosition = "right" }) => {
    return (
        <div className="flex items-center gap-2 lg:gap-3">
            {dotPosition === "left" && (
                <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-surface/30 lg:h-10.5 lg:w-10.5">
                    <div className="flex h-5 w-5 items-center justify-center rounded-full bg-surface/50 lg:h-7 lg:w-7">
                        <span className="h-2 w-2 rounded-full bg-surface lg:h-3 lg:w-3" />
                    </div>
                </div>
            )}

            <span className="rounded-full h-11 linear-background xl:px-6.5 lg:px-4 px-5 py-2 body-s text-accent flex items-center">
                {title}
            </span>

            {dotPosition === "right" && (
                <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-surface/30 lg:h-10.5 lg:w-10.5">
                    <div className="flex h-5 w-5 items-center justify-center rounded-full bg-surface/50 lg:h-7 lg:w-7">
                        <span className="h-2 w-2 rounded-full bg-surface lg:h-3 lg:w-3" />
                    </div>
                </div>
            )}
        </div>
    );
};

export default FloatingLabel