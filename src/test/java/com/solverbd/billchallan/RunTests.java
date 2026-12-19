package com.solverbd.billchallan;

import org.junit.platform.engine.discovery.DiscoverySelectors;
import org.junit.platform.launcher.Launcher;
import org.junit.platform.launcher.LauncherDiscoveryRequest;
import org.junit.platform.launcher.core.LauncherDiscoveryRequestBuilder;
import org.junit.platform.launcher.core.LauncherFactory;
import org.junit.platform.launcher.listeners.SummaryGeneratingListener;
import org.junit.platform.launcher.listeners.TestExecutionSummary;

import java.io.PrintWriter;

/**
 * Minimal test launcher for sandboxes without Maven/Gradle: runs all JUnit 5 tests
 * under com.solverbd.billchallan and prints a summary. Exit code 1 on failures.
 */
public class RunTests {

    public static void main(String[] args) {
        LauncherDiscoveryRequest request = LauncherDiscoveryRequestBuilder.request()
                .selectors(DiscoverySelectors.selectPackage("com.solverbd.billchallan"))
                .build();
        Launcher launcher = LauncherFactory.create();
        SummaryGeneratingListener listener = new SummaryGeneratingListener();
        launcher.registerTestExecutionListeners(listener);
        launcher.execute(request);
        TestExecutionSummary summary = listener.getSummary();
        PrintWriter out = new PrintWriter(System.out, true);
        summary.printTo(out);
        summary.printFailuresTo(out, 30);
        System.out.println("Tests found: " + summary.getTestsFoundCount()
                + ", succeeded: " + summary.getTestsSucceededCount()
                + ", failed: " + summary.getTestsFailedCount()
                + ", skipped: " + summary.getTestsSkippedCount());
        System.exit(summary.getTotalFailureCount() > 0 ? 1 : 0);
    }
}
