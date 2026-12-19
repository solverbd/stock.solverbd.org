package com.solverbd.billchallan.common.exception;

import java.time.Instant;
import java.util.List;

public record ErrorResponse(
        Instant timestamp,
        int status,
        String code,
        String message,
        List<FieldErrorItem> fieldErrors,
        String path
) {
    public record FieldErrorItem(String field, String message) {
    }

    public static ErrorResponse of(int status, String code, String message, String path, List<FieldErrorItem> errors) {
        return new ErrorResponse(Instant.now(), status, code, message, errors == null || errors.isEmpty() ? null : errors, path);
    }
}
