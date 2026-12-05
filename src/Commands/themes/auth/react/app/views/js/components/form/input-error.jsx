import { cn } from "@/utils";

export default function InputError({ message, className = "", ...props }) {
    return message ? (
        <p className={cn("text-[13px] text-destructive", className)} {...props}>
            {message}
        </p>
    ) : null;
}
