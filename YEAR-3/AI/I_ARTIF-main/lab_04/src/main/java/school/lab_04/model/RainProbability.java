package school.lab_04.model;

public enum RainProbability {
    LOW(20),
    MEDIUM(50),
    HIGH(80);

    private final int center;

    RainProbability(int center) {
        this.center = center;
    }

    public int getCenter() {
        return center;
    }
}
