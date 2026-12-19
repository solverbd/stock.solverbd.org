#!/usr/bin/env bash
# Compiles main + test sources with ECJ and runs the JUnit 5 suite via RunTests.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"
JAVA="${JAVA:-/home/user/tools/jdk/jdk4py/java-runtime/bin/java}"
ECJ="${ECJ:-/home/user/tools/ecj/ctxo-jdt-analyzer-17.jar}"
LIB_DIR="${LIB_DIR:-/home/user/tools/lib2}"
CP=$(ls "$LIB_DIR"/*.jar 2>/dev/null | tr '\n' ':')

rm -rf out out-test && mkdir -p out out-test
"$JAVA" -cp "$ECJ" org.eclipse.jdt.internal.compiler.batch.Main -17 -nowarn -parameters -cp "$CP" -d out $(find src/main/java -name '*.java')
"$JAVA" -cp "$ECJ" org.eclipse.jdt.internal.compiler.batch.Main -17 -nowarn -parameters -cp "out:$CP" -d out-test $(find src/test/java -name '*.java')
"$JAVA" -cp "out-test:out:src/test/resources:src/main/resources:$CP" com.solverbd.billchallan.RunTests "$@"
