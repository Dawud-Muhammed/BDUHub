import type { ComponentProps } from "react";

export function Logo(props: ComponentProps<"img">) {
    return <img src="/images/bduhub-mark.svg" alt="BDUHub" {...props} />;
}
