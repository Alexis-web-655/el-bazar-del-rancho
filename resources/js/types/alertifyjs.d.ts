declare module 'alertifyjs' {
    interface Alertify {
        success(message: string): void;
        error(message: string): void;
        message(message: string): void;
        warning(message: string): void;
    }

    const alertify: Alertify;
    export default alertify;
}
