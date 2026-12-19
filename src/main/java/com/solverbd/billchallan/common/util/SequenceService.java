package com.solverbd.billchallan.common.util;

import org.springframework.jdbc.core.JdbcTemplate;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Propagation;
import org.springframework.transaction.annotation.Transactional;

import java.time.Year;

/**
 * Generates human readable document numbers, e.g. BILL-2026-0001, WO-2026-0001, MR-2026-0001.
 * Sequence counters are persisted in number_sequences and incremented atomically.
 */
@Service
public class SequenceService {

    private final JdbcTemplate jdbcTemplate;

    public SequenceService(JdbcTemplate jdbcTemplate) {
        this.jdbcTemplate = jdbcTemplate;
    }

    @Transactional(propagation = Propagation.REQUIRES_NEW)
    public String nextNumber(String prefix) {
        int year = Year.now().getValue();
        int updated = jdbcTemplate.update(
                "UPDATE number_sequences SET last_number = last_number + 1 WHERE prefix_key = ? AND series_year = ?",
                prefix, year);
        if (updated == 0) {
            try {
                jdbcTemplate.update("INSERT INTO number_sequences (prefix_key, series_year, last_number) VALUES (?, ?, 1)",
                        prefix, year);
            } catch (Exception exists) {
                jdbcTemplate.update(
                        "UPDATE number_sequences SET last_number = last_number + 1 WHERE prefix_key = ? AND series_year = ?",
                        prefix, year);
            }
        }
        Integer current = jdbcTemplate.queryForObject(
                "SELECT last_number FROM number_sequences WHERE prefix_key = ? AND series_year = ?",
                Integer.class, prefix, year);
        int value = current == null ? 1 : current;
        return String.format("%s-%d-%04d", prefix, year, value);
    }
}
